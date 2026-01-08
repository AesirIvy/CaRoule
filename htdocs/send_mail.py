import datetime
import pathlib
import smtplib
import sys

from email.mime.multipart import MIMEMultipart
from email.mime.text import MIMEText

args_count = len(sys.argv) - 1

if args_count < 4:
	args = ["sender_email", "receiver_email", "subject", "message"]
	print("[ERROR] Missing args, received:")
	for pos, arg in enumerate(sys.argv[1:]):
		print(f"{args[pos-1]}: {arg}")
	exit()

SMTP = "localhost"
PORT = 8025

SENDER = sys.argv[1]
RECEIVER = sys.argv[2]
SUBJECT = sys.argv[3]
DATE = str(datetime.datetime.now())

message = MIMEMultipart()

message["From"] = SENDER
message["To"] = RECEIVER
message["Subject"] = SUBJECT
message["Date"] = DATE

message.attach(MIMEText(sys.argv[4], "html", "utf-8"))

try:
	with smtplib.SMTP(SMTP, PORT) as server:
		server.sendmail(SENDER, RECEIVER, message.as_string())
except ConnectionRefusedError:
	cwd = pathlib.Path.cwd()
	while cwd.name != "htdocs":
		if cwd.parent == cwd:
			raise Exception("Where the fuck are you running this script?")
		cwd = cwd.parent
	email_dir = cwd / "email"
	email_dir.mkdir(exist_ok=True)
	receiver_dir = email_dir / RECEIVER
	receiver_dir.mkdir(exist_ok=True)
	file_path = receiver_dir / f"{DATE.replace(':', '-')}.eml"
	with file_path.open("w+", encoding="utf-8") as file:
		file.write(message.as_string())
