 const params = new URLSearchParams(window.location.search);
  const error = params.get("error");
  if (error) {
    document.getElementById("errorBox").textContent = decodeURIComponent(error);
  }