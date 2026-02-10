@echo off
rem START or STOP Services
rem ----------------------------------
rem Check if argument is STOP or START

if not ""%1"" == ""START"" goto stop

if exist C:\Xamps\hypersonic\scripts\ctl.bat (start /MIN /B C:\Xamps\server\hsql-sample-database\scripts\ctl.bat START)
if exist C:\Xamps\ingres\scripts\ctl.bat (start /MIN /B C:\Xamps\ingres\scripts\ctl.bat START)
if exist C:\Xamps\mysql\scripts\ctl.bat (start /MIN /B C:\Xamps\mysql\scripts\ctl.bat START)
if exist C:\Xamps\postgresql\scripts\ctl.bat (start /MIN /B C:\Xamps\postgresql\scripts\ctl.bat START)
if exist C:\Xamps\apache\scripts\ctl.bat (start /MIN /B C:\Xamps\apache\scripts\ctl.bat START)
if exist C:\Xamps\openoffice\scripts\ctl.bat (start /MIN /B C:\Xamps\openoffice\scripts\ctl.bat START)
if exist C:\Xamps\apache-tomcat\scripts\ctl.bat (start /MIN /B C:\Xamps\apache-tomcat\scripts\ctl.bat START)
if exist C:\Xamps\resin\scripts\ctl.bat (start /MIN /B C:\Xamps\resin\scripts\ctl.bat START)
if exist C:\Xamps\jetty\scripts\ctl.bat (start /MIN /B C:\Xamps\jetty\scripts\ctl.bat START)
if exist C:\Xamps\subversion\scripts\ctl.bat (start /MIN /B C:\Xamps\subversion\scripts\ctl.bat START)
rem RUBY_APPLICATION_START
if exist C:\Xamps\lucene\scripts\ctl.bat (start /MIN /B C:\Xamps\lucene\scripts\ctl.bat START)
if exist C:\Xamps\third_application\scripts\ctl.bat (start /MIN /B C:\Xamps\third_application\scripts\ctl.bat START)
goto end

:stop
echo "Stopping services ..."
if exist C:\Xamps\third_application\scripts\ctl.bat (start /MIN /B C:\Xamps\third_application\scripts\ctl.bat STOP)
if exist C:\Xamps\lucene\scripts\ctl.bat (start /MIN /B C:\Xamps\lucene\scripts\ctl.bat STOP)
rem RUBY_APPLICATION_STOP
if exist C:\Xamps\subversion\scripts\ctl.bat (start /MIN /B C:\Xamps\subversion\scripts\ctl.bat STOP)
if exist C:\Xamps\jetty\scripts\ctl.bat (start /MIN /B C:\Xamps\jetty\scripts\ctl.bat STOP)
if exist C:\Xamps\hypersonic\scripts\ctl.bat (start /MIN /B C:\Xamps\server\hsql-sample-database\scripts\ctl.bat STOP)
if exist C:\Xamps\resin\scripts\ctl.bat (start /MIN /B C:\Xamps\resin\scripts\ctl.bat STOP)
if exist C:\Xamps\apache-tomcat\scripts\ctl.bat (start /MIN /B /WAIT C:\Xamps\apache-tomcat\scripts\ctl.bat STOP)
if exist C:\Xamps\openoffice\scripts\ctl.bat (start /MIN /B C:\Xamps\openoffice\scripts\ctl.bat STOP)
if exist C:\Xamps\apache\scripts\ctl.bat (start /MIN /B C:\Xamps\apache\scripts\ctl.bat STOP)
if exist C:\Xamps\ingres\scripts\ctl.bat (start /MIN /B C:\Xamps\ingres\scripts\ctl.bat STOP)
if exist C:\Xamps\mysql\scripts\ctl.bat (start /MIN /B C:\Xamps\mysql\scripts\ctl.bat STOP)
if exist C:\Xamps\postgresql\scripts\ctl.bat (start /MIN /B C:\Xamps\postgresql\scripts\ctl.bat STOP)

:end

