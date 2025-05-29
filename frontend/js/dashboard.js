$(document).ready(function() {
    // Sidebar toggle
    $('#sidebarCollapse').on('click', function() {
        $('#sidebar').toggleClass('active');
    });

    // Navigation
    $('a[data-section]').on('click', function(e) {
        e.preventDefault();
        const section = $(this).data('section');
        $('.content-section').hide();
        $(`#${section}-section`).show();
        $('li').removeClass('active');
        $(this).parent().addClass('active');
    });

    // Check authentication and load user data
    checkAuth();

    // Logout handler
    $('#logout').on('click', function(e) {
        e.preventDefault();
        logout();
    });

    // Profile form submission
    $('#profile-form').on('submit', function(e) {
        e.preventDefault();
        updateProfile();
    });

    // Edit form submission
    $('#save-edit').on('click', function() {
        saveEdit();
    });
});

function checkAuth() {
    const token = localStorage.getItem('token');
    if (!token) {
        window.location.href = 'login.html';
        return;
    }

    // Load user data and initialize dashboard
    $.ajax({
        url: '/dashboard/profile',
        method: 'GET',
        headers: { 'Authorization': `Bearer ${token}` },
        success: function(response) {
            $('#first_name').val(response.first_name);
            $('#last_name').val(response.last_name);
            $('#email').val(response.email);
            $('#phone_number').val(response.phone_number);
            initializeDashboard(response);
        },
        error: function() {
            window.location.href = 'login.html';
        }
    });
}

function initializeDashboard(user) {
    // Display user info
    $('#userInfo').text(`Welcome, ${user.name}`);
    
    // Show/hide role-specific elements
    if (user.role === 'ADMIN') {
        $('.admin-only').show();
    } else if (user.role === 'TRAINER') {
        $('.trainer-only').show();
    }

    // Load dashboard stats
    loadDashboardStats();

    // Load initial data based on role
    if (user.role === 'ADMIN') {
        loadMembers();
        loadTrainers();
    } else if (user.role === 'TRAINER') {
        loadMyMembers();
        loadSessions();
    }
}

function loadDashboardStats() {
    $.ajax({
        url: '/dashboard/stats',
        method: 'GET',
        headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
        success: function(stats) {
            displayStats(stats);
        }
    });
}

function displayStats(stats) {
    const container = $('#stats-container');
    container.empty();

    if (stats.total_members !== undefined) {
        // Admin stats
        container.append(`
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-users"></i>
                    <h3>${stats.total_members}</h3>
                    <p>Total Members</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-dumbbell"></i>
                    <h3>${stats.total_trainers}</h3>
                    <p>Total Trainers</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-user-check"></i>
                    <h3>${stats.active_members}</h3>
                    <p>Active Members</p>
                </div>
            </div>
        `);
    } else if (stats.assigned_members !== undefined) {
        // Trainer stats
        container.append(`
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-user-friends"></i>
                    <h3>${stats.assigned_members.length}</h3>
                    <p>Assigned Members</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-calendar-check"></i>
                    <h3>${stats.upcoming_sessions.length}</h3>
                    <p>Upcoming Sessions</p>
                </div>
            </div>
        `);
    } else {
        // Member stats
        container.append(`
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-dumbbell"></i>
                    <h3>${stats.progress.total_sessions}</h3>
                    <p>Total Sessions</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-star"></i>
                    <h3>${stats.progress.avg_rating.toFixed(1)}</h3>
                    <p>Average Rating</p>
                </div>
            </div>
        `);
    }
}

function loadMembers() {
    $.ajax({
        url: '/dashboard/members',
        method: 'GET',
        headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
        success: function(members) {
            const tbody = $('#members-table tbody');
            tbody.empty();
            members.forEach(member => {
                tbody.append(`
                    <tr>
                        <td>${member.name}</td>
                        <td>${member.email}</td>
                        <td>${member.phone}</td>
                        <td>${member.membership_status}</td>
                        <td>
                            <button class="btn btn-sm btn-primary btn-action" onclick="editUser(${member.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger btn-action" onclick="deleteUser(${member.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
        }
    });
}

function loadTrainers() {
    $.ajax({
        url: '/dashboard/trainers',
        method: 'GET',
        headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
        success: function(trainers) {
            const tbody = $('#trainers-table tbody');
            tbody.empty();
            trainers.forEach(trainer => {
                tbody.append(`
                    <tr>
                        <td>${trainer.name}</td>
                        <td>${trainer.email}</td>
                        <td>${trainer.phone}</td>
                        <td>${trainer.specialization}</td>
                        <td>
                            <button class="btn btn-sm btn-primary btn-action" onclick="editUser(${trainer.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger btn-action" onclick="deleteUser(${trainer.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
        }
    });
}

function loadMyMembers() {
    $.ajax({
        url: '/dashboard/members',
        method: 'GET',
        headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
        success: function(members) {
            const tbody = $('#my-members-table tbody');
            tbody.empty();
            members.forEach(member => {
                tbody.append(`
                    <tr>
                        <td>${member.name}</td>
                        <td>${member.email}</td>
                        <td>${member.membership_status}</td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: ${member.progress}%" 
                                     aria-valuenow="${member.progress}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                </div>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary btn-action" onclick="viewMemberProgress(${member.id})">
                                <i class="fas fa-chart-line"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
        }
    });
}

function loadSessions() {
    $.ajax({
        url: '/dashboard/sessions',
        method: 'GET',
        headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
        success: function(sessions) {
            const tbody = $('#sessions-table tbody');
            tbody.empty();
            sessions.forEach(session => {
                tbody.append(`
                    <tr>
                        <td>${session.member_name}</td>
                        <td>${new Date(session.date).toLocaleDateString()}</td>
                        <td>${session.time}</td>
                        <td>${session.status}</td>
                        <td>
                            <button class="btn btn-sm btn-primary btn-action" onclick="editSession(${session.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger btn-action" onclick="cancelSession(${session.id})">
                                <i class="fas fa-times"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
        }
    });
}

function updateProfile() {
    const formData = {
        first_name: $('#first_name').val(),
        last_name: $('#last_name').val(),
        email: $('#email').val(),
        phone_number: $('#phone_number').val()
    };

    $.ajax({
        url: '/dashboard/profile',
        method: 'PUT',
        headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
        data: JSON.stringify(formData),
        contentType: 'application/json',
        success: function(response) {
            alert('Profile updated successfully');
            checkAuth(); // Reload user data
        },
        error: function() {
            alert('Failed to update profile');
        }
    });
}

function editUser(id) {
    $.ajax({
        url: `/users/${id}`,
        method: 'GET',
        headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
        success: function(user) {
            $('#edit-id').val(user.id);
            $('#edit-name').val(user.name);
            $('#edit-email').val(user.email);
            $('#edit-phone').val(user.phone);
            $('#editModal').modal('show');
        }
    });
}

function saveEdit() {
    const id = $('#edit-id').val();
    const formData = {
        name: $('#edit-name').val(),
        email: $('#edit-email').val(),
        phone: $('#edit-phone').val()
    };

    $.ajax({
        url: `/users/${id}`,
        method: 'PUT',
        headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
        data: JSON.stringify(formData),
        contentType: 'application/json',
        success: function() {
            $('#editModal').modal('hide');
            loadMembers();
            loadTrainers();
        }
    });
}

function deleteUser(id) {
    if (confirm('Are you sure you want to delete this user?')) {
        $.ajax({
            url: `/users/${id}`,
            method: 'DELETE',
            headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
            success: function() {
                loadMembers();
                loadTrainers();
            }
        });
    }
}

function logout() {
    localStorage.removeItem('token');
    window.location.href = 'login.html';
} 