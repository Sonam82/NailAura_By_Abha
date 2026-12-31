$phpBinary = 'C:\Users\sonam\AppData\Roaming\Local\lightning-services\php-8.2.29+0\bin\win64\php.exe'
$phpConfig = 'C:\Users\sonam\AppData\Roaming\Local\run\Yq0QcoSJu\conf\php\php.ini'
$wpCli = 'C:\Users\sonam\AppData\Local\Programs\Local\resources\extraResources\bin\wp-cli\wp-cli.phar'
$env:PATH = 'C:\Users\sonam\AppData\Roaming\Local\lightning-services\mysql-8.4.0\bin\win64\bin;' + $env:PATH
& $phpBinary -c $phpConfig -d display_errors=0 $wpCli '--path=C:\Users\sonam\Local Sites\nailaura\app\public' @args
exit $LASTEXITCODE
