document.addEventListener("DOMContentLoaded", () => {
  const token = localStorage.getItem("token");
  const role = localStorage.getItem("role");

  const authArea = document.getElementById("authArea");
  const guestMenu = document.getElementById("guestMenu");

  if (token) {
    // Hilangkan menu guest
    if (guestMenu) guestMenu.remove();

    authArea.innerHTML = `
      <button class="btn btn-outline-light" id="logoutBtn">
        Logout
      </button>
    `;

    document.getElementById("logoutBtn").addEventListener("click", async () => {
      await fetch("/api/logout", {
        method: "POST",
        headers: {
          Authorization: "Bearer " + token,
          Accept: "application/json",
        },
      });

      localStorage.clear();
      window.location.href = "/";
    });
  }
});
