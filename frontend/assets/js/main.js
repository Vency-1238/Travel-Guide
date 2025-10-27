// API Configuration
const API_URL = 'http://localhost/travel-guide/backend/public/api';

// Token Management
const TokenManager = {
    set: (token) => localStorage.setItem('auth_token', token),
    get: () => localStorage.getItem('auth_token'),
    remove: () => localStorage.removeItem('auth_token'),
    isValid: () => !!TokenManager.get()
};

// User Management
const UserManager = {
    set: (user) => localStorage.setItem('user_data', JSON.stringify(user)),
    get: () => JSON.parse(localStorage.getItem('user_data') || 'null'),
    remove: () => localStorage.removeItem('user_data'),
    isAdmin: () => {
        const user = UserManager.get();
        return user && user.role === 'admin';
    },
    isUser: () => {
        const user = UserManager.get();
        return user && user.role === 'user';
    }
};

// API Helper Functions
const API = {
    async request(endpoint, options = {}) {
        const url = `${API_URL}${endpoint}`;
        const headers = {
            'Content-Type': 'application/json',
            ...options.headers
        };

        const token = TokenManager.get();
        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }

        try {
            const response = await fetch(url, {
                ...options,
                headers
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Request failed');
            }

            return data;
        } catch (error) {
            console.error('API Request Error:', error);
            throw error;
        }
    },

    async get(endpoint) {
        return this.request(endpoint, { method: 'GET' });
    },

    async post(endpoint, body) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(body)
        });
    },

    async put(endpoint, body) {
        return this.request(endpoint, {
            method: 'PUT',
            body: JSON.stringify(body)
        });
    },

    async delete(endpoint) {
        return this.request(endpoint, { method: 'DELETE' });
    }
};

// Authentication Functions
const Auth = {
    async register(name, email, password) {
        const response = await API.post('/auth/register', { name, email, password });
        if (response.status === 'success') {
            TokenManager.set(response.data.token);
            UserManager.set(response.data.user);
        }
        return response;
    },

    async login(email, password, isAdmin = false) {
        const response = await API.post('/auth/login', { email, password, is_admin: isAdmin });
        if (response.status === 'success') {
            TokenManager.set(response.data.token);
            UserManager.set(response.data.user);
        }
        return response;
    },

    logout() {
        TokenManager.remove();
        UserManager.remove();
        window.location.href = '/frontend/pages/auth/login.html';
    },

    async checkAuth() {
        if (!TokenManager.isValid()) {
            return false;
        }
        try {
            const response = await API.get('/auth/me');
            return response.status === 'success';
        } catch {
            return false;
        }
    },

    requireAuth() {
        if (!TokenManager.isValid()) {
            window.location.href = '/frontend/pages/auth/login.html';
            return false;
        }
        return true;
    },

    requireAdmin() {
        if (!TokenManager.isValid() || !UserManager.isAdmin()) {
            window.location.href = '/frontend/pages/auth/login.html';
            return false;
        }
        return true;
    }
};

// Package Functions
const Packages = {
    async getAll(search = '') {
        const endpoint = search ? `/packages?search=${encodeURIComponent(search)}` : '/packages';
        return await API.get(endpoint);
    },

    async getFeatured() {
        return await API.get('/packages/featured');
    },

    async getById(id) {
        return await API.get(`/packages/${id}`);
    }
};

// Booking Functions
const Bookings = {
    async create(packageId, travelDate, numTravelers) {
        return await API.post('/bookings', {
            package_id: packageId,
            travel_date: travelDate,
            num_travelers: numTravelers
        });
    },

    async getMyBookings() {
        return await API.get('/bookings/my-bookings');
    },

    async getById(id) {
        return await API.get(`/bookings/${id}`);
    }
};

// Admin Functions
const Admin = {
    async getStats() {
        return await API.get('/admin/stats');
    },

    async createPackage(packageData) {
        return await API.post('/admin/packages', packageData);
    },

    async updatePackage(id, packageData) {
        return await API.put(`/admin/packages/${id}`, packageData);
    },

    async deletePackage(id) {
        return await API.delete(`/admin/packages/${id}`);
    },

    async getAllBookings(status = '') {
        const endpoint = status ? `/admin/bookings?status=${status}` : '/admin/bookings';
        return await API.get(endpoint);
    },

    async updateBookingStatus(id, status) {
        return await API.put(`/admin/bookings/${id}/status`, { status });
    }
};

// UI Helper Functions
const UI = {
    showAlert(message, type = 'success') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
        alertDiv.style.zIndex = '9999';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);

        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    },

    showLoading(element) {
        if (element) {
            element.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"></div></div>';
        }
    },

    formatCurrency(amount) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD'
        }).format(amount);
    },

    formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    },

    getStatusBadge(status) {
        const badges = {
            'Pending': 'warning',
            'Confirmed': 'success',
            'Canceled': 'danger'
        };
        return `<span class="badge bg-${badges[status] || 'secondary'}">${status}</span>`;
    }
};

// Update navigation based on auth state
function updateNavigation() {
    const user = UserManager.get();
    const navAuthLinks = document.getElementById('navAuthLinks');
    
    if (navAuthLinks) {
        if (user) {
            const dashboardLink = user.role === 'admin' 
                ? '/frontend/pages/admin/dashboard.html' 
                : '/frontend/pages/dashboard/user_dashboard.html';
            
            navAuthLinks.innerHTML = `
                <li class="nav-item">
                    <a class="nav-link" href="${dashboardLink}">Dashboard</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        ${user.name || user.username}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="Auth.logout()">Logout</a></li>
                    </ul>
                </li>
            `;
        } else {
            navAuthLinks.innerHTML = `
                <li class="nav-item">
                    <a class="nav-link" href="/frontend/pages/auth/login.html">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/frontend/pages/auth/register.html">Register</a>
                </li>
            `;
        }
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    updateNavigation();
});
