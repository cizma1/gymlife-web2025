class AdminService {
    constructor() {
        this.baseUrl = '/api';
        this.token = localStorage.getItem('token');
    }

    async makeRequest(endpoint, method = 'GET', data = null) {
        const headers = {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${this.token}`
        };

        const options = {
            method,
            headers,
            body: data ? JSON.stringify(data) : null
        };

        try {
            const response = await fetch(`${this.baseUrl}${endpoint}`, options);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return await response.json();
        } catch (error) {
            console.error('API request failed:', error);
            throw error;
        }
    }

    // User Management
    async getAllUsers() {
        return this.makeRequest('/users');
    }

    async getUserById(id) {
        return this.makeRequest(`/users/id/${id}`);
    }

    async createUser(userData) {
        return this.makeRequest('/users/register', 'POST', userData);
    }

    async updateUser(id, userData) {
        return this.makeRequest(`/users/${id}`, 'PUT', userData);
    }

    async deleteUser(id) {
        return this.makeRequest(`/users/${id}`, 'DELETE');
    }

    // Authentication
    async login(credentials) {
        const response = await this.makeRequest('/auth/login', 'POST', credentials);
        if (response.data && response.data.token) {
            this.token = response.data.token;
            localStorage.setItem('token', response.data.token);
        }
        return response;
    }

    async logout() {
        localStorage.removeItem('token');
        this.token = null;
    }

    isAuthenticated() {
        return !!this.token;
    }
} 