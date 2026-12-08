"""Run on Linux: python3 -m unittest test_projectctl.py. No real Docker calls."""
import contextlib
import importlib.util
import io
from pathlib import Path
import subprocess
import tempfile
import unittest
from unittest.mock import patch

spec = importlib.util.spec_from_file_location('projectctl', Path(__file__).with_name('projectctl.py'))
ctl = importlib.util.module_from_spec(spec)
spec.loader.exec_module(ctl)

class ProjectControlTests(unittest.TestCase):
    def setUp(self):
        self.tmp = tempfile.TemporaryDirectory()
        self.root_patch = patch.object(ctl, 'ROOT', Path(self.tmp.name))
        self.root_patch.start()
        ctl.save({'EGIA_STAGING_ENABLED': True, 'IKASTEN_ENABLED': False})

    def tearDown(self):
        self.root_patch.stop()
        self.tmp.cleanup()

    def main(self, *args):
        with patch('sys.argv', ['projectctl', *args]), patch.object(ctl.os, 'geteuid', return_value=0):
            ctl.main()

    def test_invalid_file_prevents_partial_apply(self):
        (ctl.ROOT/'projects.env').write_text('EGIA_STAGING_ENABLED=false\nIKASTEN_ENABLED=maybe\n')
        with patch.object(ctl, 'reconcile') as reconcile:
            with self.assertRaises(ValueError):
                self.main('apply')
            reconcile.assert_not_called()

    def test_disabled_backup_does_not_spawn_any_process(self):
        with patch.object(ctl.subprocess, 'run') as run, contextlib.redirect_stdout(io.StringIO()):
            self.main('run', 'ikasten', 'backup')
            run.assert_not_called()

    def test_disabled_restart_is_rejected(self):
        with patch.object(ctl, 'compose') as compose:
            with self.assertRaisesRegex(ValueError, 'projectctl on ikasten'):
                self.main('run', 'ikasten', 'restart')
            compose.assert_not_called()

    def test_on_never_runs_migrations_or_builds(self):
        with patch.object(ctl, 'compose') as compose:
            ctl.reconcile('ikasten', True)
            args = compose.call_args.args
            self.assertIn('--no-deps', args)
            self.assertIn('--no-build', args)
            self.assertNotIn('migrate', args)
            self.assertEqual(args[-2:], ('db', 'app'))

    def test_off_persists_before_stopping_and_preserves_other_project(self):
        def reconcile(name, enabled):
            self.assertFalse(ctl.states()['EGIA_STAGING_ENABLED'])
            self.assertFalse(ctl.states()['IKASTEN_ENABLED'])
            self.assertEqual((name, enabled), ('egia-staging', False))
        with patch.object(ctl, 'reconcile', side_effect=reconcile):
            self.main('off', 'egia-staging')

    def test_failure_keeps_desired_state_visible(self):
        with patch.object(ctl, 'reconcile', side_effect=subprocess.CalledProcessError(1, ['docker'])):
            with self.assertRaises(subprocess.CalledProcessError):
                self.main('on', 'ikasten')
        self.assertTrue(ctl.states()['IKASTEN_ENABLED'])

    def test_unregistered_project_is_rejected(self):
        with patch.object(ctl, 'reconcile') as reconcile:
            with self.assertRaises(ValueError):
                self.main('off', 'freeliga')
            reconcile.assert_not_called()

if __name__ == '__main__':
    unittest.main()
