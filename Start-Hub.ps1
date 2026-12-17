$ErrorActionPreference='Stop'
Set-Location "$PSScriptRoot\hub"
if(Test-Path "$PSScriptRoot\php.ini"){
 $env:PHPRC=$PSScriptRoot
 $dir=((Get-Content "$PSScriptRoot\php.ini" | Select-String '^extension_dir=' | Select-Object -First 1).Line.Split('=')[1]).Trim('"')
 if($dir){$env:Path="$(Split-Path $dir);$env:Path"}
}
if($args.Count){php artisan @args;exit $LASTEXITCODE}
Set-Location public
php -S 127.0.0.1:8108 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
