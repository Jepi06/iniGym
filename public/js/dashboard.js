document.addEventListener("DOMContentLoaded", async () => {
    const token = localStorage.getItem("token");

    if (!token) {
        window.location.href = "/login";
        return;
    }

    const res = await fetch("/api/me", {
        headers: {
            Authorization: "Bearer " + token,
            Accept: "application/json",
        },
    });

    if (res.status === 401) {
        localStorage.clear();
        window.location.href = "/login";
        return;
    }

    const user = await res.json();

    document.getElementById("membershipCard").innerHTML = `
        <h5 class="fw-bold mb-2">👤 ${user.name}</h5>
        <p class="mb-1">Role: <strong>${user.role}</strong></p>
        <p class="mb-0 text-success">Membership aktif</p>
    `;

    document.getElementById("extendCard")?.classList.remove("d-none");
});
