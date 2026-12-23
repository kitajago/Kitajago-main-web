$ErrorActionPreference = 'Stop'

Start-Process -FilePath 'C:\Program Files\Herd\Herd.exe'
Start-Process -FilePath 'C:\Program Files\FlyEnv\FlyEnv.exe'
Start-Process -FilePath 'chrome.exe' -ArgumentList 'http://kitajago.test'