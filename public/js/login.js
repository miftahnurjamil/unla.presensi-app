document.addEventListener("DOMContentLoaded", async () => {
  const loginForm = document.getElementById("loginForm");

  loginForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const role = document.getElementById("role").value;
    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    if (!role) {
      showAlert("Pilih role terlebih dahulu", "error");
      return;
    }

    const response = await fetch(API_URL + "/otentikasi/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        username,
        password,
      }),
    });

    const result = await response.json();

    if (!response.ok) {
      showAlert(result.error || "Login gagal", "error");
      return;
    }

    // Verify role
    if (result.user.role !== role) {
      showAlert("Role tidak sesuai. Gunakan akun yang tepat.", "error");
      return;
    }

    setToken(result.token);
    setUser(result.user);
    showAlert("Login berhasil", "success");

    setTimeout(() => {
      if (result.user.role === "dosen") {
        window.location.href = "/soa-kehadiran-php/?page=lecturer";
      } else if (result.user.role === "mahasiswa") {
        window.location.href = "/soa-kehadiran-php/?page=student";
      } else if (result.user.role === "admin") {
        window.location.href = "/soa-kehadiran-php/?page=admin";
      }
    }, 1000);
  });
});

function showAlert(message, type = "info") {
  const alert = document.getElementById("alert");
  alert.textContent = message;
  alert.className = `alert show ${type}`;

  setTimeout(() => {
    alert.classList.remove("show");
  }, 3000);
}

const API_URL = "/soa-kehadiran-php/api";

function getToken() {
  return localStorage.getItem("token");
}

function setToken(token) {
  localStorage.setItem("token", token);
}

function setUser(user) {
  localStorage.setItem("user", JSON.stringify(user));
}
