const container = document.getElementById("container");
const registerBtn = document.getElementById("register");
const loginBtn = document.getElementById("login");

// Toggle between sign-up and sign-in panels
registerBtn.addEventListener("click", () => {
  container.classList.add("active");
});

loginBtn.addEventListener("click", () => {
  container.classList.remove("active");
});

// Initialize auth service
AuthService.init();

// Add loading indicator
const loadingIndicator = document.createElement('div');
loadingIndicator.className = 'loading-indicator';
loadingIndicator.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
document.body.appendChild(loadingIndicator);

// Subscribe to auth state changes
AuthService.subscribe((state) => {
    if (state.isLoading) {
        loadingIndicator.style.display = 'flex';
    } else {
        loadingIndicator.style.display = 'none';
        
        // Redirect if already authenticated
        if (state.isAuthenticated) {
            window.location.href = 'index.html';
        }
    }
});

// Handle login form submit
document.querySelector(".sign-in form").addEventListener("submit", async function (e) {
    e.preventDefault();
    const email = document.getElementById("logEmail").value.trim();
    const password = document.getElementById("logPassword").value.trim();

    if (!email || !password) {
        toastr.error("Please enter both email and password.");
        return;
    }

    try {
        await AuthService.login({ email, password });
        window.location.href = 'index.html';
    } catch (error) {
        toastr.error(error.responseJSON?.message || "Login failed. Please try again.");
    }
});

// Handle register form submit
document.querySelector(".sign-up form").addEventListener("submit", async function (e) {
    e.preventDefault();
    const first_name = document.getElementById("regFirstName").value.trim();
    const last_name = document.getElementById("regLastName").value.trim();
    const email = document.getElementById("regEmail").value.trim();
    const password = document.getElementById("regPassword").value.trim();
    const phone_number = document.getElementById("regPhone").value.trim();

    if (!first_name || !last_name || !email || !password) {
        toastr.error("Please fill in all required fields.");
        return;
    }

    try {
        const response = await $.ajax({
            url: Constants.PROJECT_BASE_URL + "users/register",
            type: "POST",
            data: JSON.stringify({ first_name, last_name, email, password, phone_number }),
            contentType: "application/json"
        });
        toastr.success("Registration successful! Please log in.");
        // Switch to login form panel
        const container = document.getElementById("container");
        container.classList.remove("active");
    } catch (error) {
        toastr.error(error.responseJSON?.message || "Registration failed. Please try again.");
    }
});
