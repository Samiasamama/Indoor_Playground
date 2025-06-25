document.addEventListener("DOMContentLoaded", function () {
    fetch("../../controller/userDashboardController.php")
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById("cardContainer");

            data.forEach(activity => {
                const card = document.createElement("div");
                card.className = "card";

                const title = document.createElement("p");
                title.style.fontWeight = "bolder";
                title.textContent = activity.NAME;

                const desc = document.createElement("p");
                desc.textContent =
                    "Welcome to our exciting range of indoor activities designed for all age groups. From thrilling trampoline zones and competitive football to immersive video games and obstacle courses, each experience is crafted to entertain, engage, and energize. Safe, fun, and memorable — there's something here for everyone to enjoy.";

                const button = document.createElement("button");
                button.className = "slot";
                button.textContent = "Take Slot";
                button.onclick = function () {
                    const activityId = activity.ACTIVITY_ID;
                    window.location.href = `../HTML/slot.html?activity_id=${activityId}`;
                };

                card.appendChild(title);
                card.appendChild(desc);
                card.appendChild(button);

                container.appendChild(card);
            });
        })

        
        .catch(error => {
            console.error("Error loading activities:", error);
        });


});
 function goHome() 
{
      window.location.href = '../HTML/userDashborad.html';
}
function goUsr()
{
      window.location.href = '../HTML/profile.html';
}
function goNtf()
{
      window.location.href ='../HTML/notification.html'
}