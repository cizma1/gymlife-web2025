// Initialize admin service
const adminService = new AdminService();

// Check authentication and admin role
if (!adminService.isAuthenticated()) {
    window.location.href = adminService.loginPath;
}

// DOM Elements
const userTableBody = document.getElementById('userTableBody');
const addUserBtn = document.getElementById('addUserBtn');
const userModal = document.getElementById('userModal');
const userForm = document.getElementById('userForm');
const modalTitle = document.getElementById('modalTitle');
const closeModalBtns = document.querySelectorAll('.close-modal');
const cancelBtn = document.getElementById('cancelBtn');
const deleteModal = document.getElementById('deleteModal');
const confirmDelete = document.getElementById('confirmDelete');
const cancelDelete = document.getElementById('cancelDelete');

// State
let currentUserId = null;
let users = [];

// Event Listeners
document.addEventListener('DOMContentLoaded', () => {
    loadUsers();
    setupEventListeners();
});

function setupEventListeners() {
    // Add User Button
    addUserBtn.addEventListener('click', () => {
        showModal('Add New User');
        userForm.reset();
        currentUserId = null;
    });

    // Close Modal Buttons
    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            userModal.style.display = 'none';
            deleteModal.style.display = 'none';
        });
    });

    // Cancel Button
    cancelBtn.addEventListener('click', () => {
        userModal.style.display = 'none';
    });

    // Form Submit
    userForm.addEventListener('submit', handleFormSubmit);

    // Delete Modal Buttons
    confirmDelete.addEventListener('click', handleDelete);
    cancelDelete.addEventListener('click', () => {
        deleteModal.style.display = 'none';
    });

    // Close modals when clicking outside
    window.addEventListener('click', (e) => {
        if (e.target === userModal) {
            userModal.style.display = 'none';
        }
        if (e.target === deleteModal) {
            deleteModal.style.display = 'none';
        }
    });
}

// Load Users
async function loadUsers() {
    try {
        const response = await adminService.getAllUsers();
        users = Array.isArray(response) ? response : response.data || [];
        renderUsers();
    } catch (error) {
        console.error('Error loading users:', error);
        showError('Failed to load users. Please try again.');
    }
}

// Render Users
function renderUsers() {
    userTableBody.innerHTML = '';
    users.forEach(user => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${user.id}</td>
            <td>${user.first_name || ''}</td>
            <td>${user.last_name || ''}</td>
            <td>${user.email || ''}</td>
            <td>${user.phone_number || '-'}</td>
            <td>${user.role || ''}</td>
            <td>${user.join_date ? new Date(user.join_date).toLocaleDateString() : '-'}</td>
            <td>
                <div class="action-buttons">
                    <button class="edit-btn" onclick="editUser(${user.id})">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="delete-btn" onclick="showDeleteModal(${user.id})">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </td>
        `;
        userTableBody.appendChild(row);
    });
}

// Show Modal
function showModal(title) {
    modalTitle.textContent = title;
    userModal.style.display = 'block';
    // Show password field only for Add New User
    const passwordGroup = document.querySelector('.password-group');
    if (title === 'Add New User') {
        passwordGroup.style.display = 'block';
        document.getElementById('userPassword').required = true;
    } else {
        passwordGroup.style.display = 'none';
        document.getElementById('userPassword').required = false;
    }
}

// Edit User
async function editUser(userId) {
    try {
        const user = await adminService.getUserById(userId);
        currentUserId = userId;
        const userData = user.data ? user.data : user;
        // Fill form with user data
        document.getElementById('userName').value = userData.first_name || '';
        document.getElementById('userLastName').value = userData.last_name || '';
        document.getElementById('userEmail').value = userData.email || '';
        document.getElementById('userPhone').value = userData.phone_number || '';
        document.getElementById('userRole').value = userData.role || '';
        showModal('Edit User');
    } catch (error) {
        console.error('Error loading user:', error);
        showError('Failed to load user data. Please try again.');
    }
}

// Handle Form Submit
async function handleFormSubmit(e) {
    e.preventDefault();
    const isNewUser = !currentUserId;
    const formData = {
        first_name: document.getElementById('userName').value,
        last_name: document.getElementById('userLastName').value,
        email: document.getElementById('userEmail').value,
        phone_number: document.getElementById('userPhone').value,
        role: document.getElementById('userRole').value
    };
    if (isNewUser) {
        formData.password = document.getElementById('userPassword').value;
    }
    try {
        if (currentUserId) {
            // Update existing user
            await adminService.updateUser(currentUserId, formData);
        } else {
            // Create new user
            await adminService.createUser(formData);
        }
        userModal.style.display = 'none';
        loadUsers(); // Reload users
        showSuccess(currentUserId ? 'User updated successfully!' : 'User created successfully!');
    } catch (error) {
        console.error('Error saving user:', error);
        showError('Failed to save user. Please try again.');
    }
}

// Show Delete Modal
function showDeleteModal(userId) {
    currentUserId = userId;
    deleteModal.style.display = 'block';
}

// Handle Delete
async function handleDelete() {
    try {
        await adminService.deleteUser(currentUserId);
        deleteModal.style.display = 'none';
        loadUsers(); // Reload users
        showSuccess('User deleted successfully!');
    } catch (error) {
        console.error('Error deleting user:', error);
        showError('Failed to delete user. Please try again.');
    }
}

// Show Success Message
function showSuccess(message) {
    // You can implement a toast or notification system here
    alert(message);
}

// Show Error Message
function showError(message) {
    // You can implement a toast or notification system here
    alert(message);
}

// Add smooth scrolling for navigation
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
}); 