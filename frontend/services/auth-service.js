const AuthService = {
    _isLoading: false,
    _authState: null,
    _listeners: [],

    // Initialize auth state
    init: function() {
        this._checkAuthState();
    },

    // Check current auth state
    _checkAuthState: function() {
        this._isLoading = true;
        this._notifyListeners();

        const token = localStorage.getItem(Constants.STORAGE.USER_TOKEN);
        if (!token) {
            this._authState = { isAuthenticated: false, user: null };
            this._isLoading = false;
            this._notifyListeners();
            return;
        }

        // Verify token with server
        $.ajax({
            url: Constants.PROJECT_BASE_URL + "auth/verify",
            type: "GET",
            headers: { 'Authorization': `Bearer ${token}` },
            success: (response) => {
                const user = response.data && response.data.user ? response.data.user : null;
                this._authState = {
                    isAuthenticated: !!user,
                    user: user
                };
                if (user) {
                    localStorage.setItem(Constants.STORAGE.USER_DATA, JSON.stringify(user));
                } else {
                    localStorage.removeItem(Constants.STORAGE.USER_DATA);
                }
            },
            error: () => {
                this._authState = { isAuthenticated: false, user: null };
                localStorage.removeItem(Constants.STORAGE.USER_TOKEN);
                localStorage.removeItem(Constants.STORAGE.USER_DATA);
            },
            complete: () => {
                this._isLoading = false;
                this._notifyListeners();
            }
        });
    },

    // Login user
    login: function(credentials) {
        return new Promise((resolve, reject) => {
            this._isLoading = true;
            this._notifyListeners();

            $.ajax({
                url: Constants.PROJECT_BASE_URL + "auth/login",
                type: "POST",
                data: JSON.stringify(credentials),
                contentType: "application/json",
                success: (result) => {
                    const user = result.data && result.data.user ? result.data.user : null;
                    const token = result.data && result.data.token ? result.data.token : null;
                    if (token) {
                        localStorage.setItem(Constants.STORAGE.USER_TOKEN, token);
                    }
                    if (user) {
                        localStorage.setItem(Constants.STORAGE.USER_DATA, JSON.stringify(user));
                    }
                    this._authState = {
                        isAuthenticated: !!user && !!token,
                        user: user
                    };
                    resolve(result);
                },
                error: (error) => {
                    reject(error);
                },
                complete: () => {
                    this._isLoading = false;
                    this._notifyListeners();
                }
            });
        });
    },

    // Logout user
    logout: function() {
        localStorage.removeItem(Constants.STORAGE.USER_TOKEN);
        localStorage.removeItem(Constants.STORAGE.USER_DATA);
        this._authState = { isAuthenticated: false, user: null };
        this._notifyListeners();
    },

    // Get current auth state
    getAuthState: function() {
        return {
            ...this._authState,
            isLoading: this._isLoading
        };
    },

    // Subscribe to auth state changes
    subscribe: function(listener) {
        this._listeners.push(listener);
        return () => {
            this._listeners = this._listeners.filter(l => l !== listener);
        };
    },

    // Notify all listeners of auth state change
    _notifyListeners: function() {
        const state = this.getAuthState();
        this._listeners.forEach(listener => listener(state));
    },

    // Check if user has specific role
    hasRole: function(role) {
        return this._authState?.user?.role === role;
    },

    // Check if user has any of the specified roles
    hasAnyRole: function(roles) {
        return roles.includes(this._authState?.user?.role);
    }
};

// Make AuthService available globally
window.AuthService = AuthService; 