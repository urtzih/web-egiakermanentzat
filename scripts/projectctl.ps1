[CmdletBinding()]
param(
    [Parameter(Position=0)][ValidateSet('status','apply','on','off','run')][string]$Command = 'status',
    [Parameter(Position=1)][ValidateSet('egia-staging','ikasten')][string]$Project,
    [Parameter(Position=2)][ValidateSet('backup','maintenance','deploy','restart','verify')][string]$Task
)
$ErrorActionPreference = 'Stop'
if ($Command -in @('on','off','run') -and -not $Project) { throw 'Indica egia-staging o ikasten.' }
if (($Command -eq 'run') -ne [bool]$Task) { throw 'Solo run requiere una tarea.' }
if ($Command -in @('status','apply') -and $Project) { throw 'Este comando no admite proyecto.' }
$remoteArgs = @('sudo','-n','/usr/local/bin/projectctl',$Command)
if ($Project) { $remoteArgs += $Project }
if ($Task) { $remoteArgs += $Task }
& ssh -o BatchMode=yes saretu-ovh @remoteArgs
if ($LASTEXITCODE -ne 0) { throw "projectctl terminó con código $LASTEXITCODE" }
