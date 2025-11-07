let currentChannelActivity = "active"

function channelActivitySwitch(activity)
{
	if (activity == currentChannelActivity) return;
	currentChannelActivity = activity;
	channelArr = document.getElementsByClassName("channel-select");
	for (channel of channelArr)
	{
		channel.classList.toggle("hidden");
	}
}

function toggleChannelView(button)
{
	container = document.getElementsByTagName("main")[0];
	channel = document.getElementById("channel");
	if (channel.classList.toggle("hidden")) {
		button.innerHTML = ">";
		container.style.gridTemplateColumns = "auto 1fr";
	} else {
		button.innerHTML = "<";
		container.style.gridTemplateColumns = "20% 80%";
	}
}

async function populateInbox(channelID, channelUsername)
{
	const response = await fetch("/message/populate", {
		method: "POST",
		headers: {"Content-Type": "application/x-www-form-urlencoded"},
		body: `channel_id=${channelID}&channel_username=${channelUsername}`
	});
	console.log(await response.text());
	location.reload();
}

async function sendMessage(channelID)
{
	text = document.getElementById("input-message").value;
	const response = await fetch("/message/add", {
		method: "POST",
		headers: {"Content-Type": "application/x-www-form-urlencoded"},
		body: `chanel_id=${channelID}&text=${text}`
	});
}
