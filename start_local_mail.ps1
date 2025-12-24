./aiosmtpd/Scripts/activate
echo "Start mailing server, listening at localhost:8025"
python -m aiosmtpd -n -l localhost:8025