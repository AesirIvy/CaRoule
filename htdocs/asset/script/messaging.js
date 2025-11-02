function toggleChannelView(button) {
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