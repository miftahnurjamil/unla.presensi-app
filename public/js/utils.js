const API_URL = '/soa-kehadiran-php/api';

function showAlert(message, type = 'info') {
    const alert = document.getElementById('alert');
    alert.textContent = message;
    alert.className = `alert show ${type}`;
    
    setTimeout(() => {
        alert.classList.remove('show');
    }, 3000);
}

function getToken() {
    return localStorage.getItem('token');
}

function setToken(token) {
    localStorage.setItem('token', token);
}

function clearToken() {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
}

function getUser() {
    const user = localStorage.getItem('user');
    return user ? JSON.parse(user) : null;
}

function setUser(user) {
    localStorage.setItem('user', JSON.stringify(user));
}

function logout() {
    clearToken();
    window.location.href = '/soa-kehadiran-php/';
}

function checkAuth() {
    if (!getToken()) {
        window.location.href = '/soa-kehadiran-php/';
    }
}

async function apiCall(endpoint, method = 'GET', data = null) {
    const options = {
        method,
        headers: {
            'Content-Type': 'application/json'
        }
    };

    const token = getToken();
    if (token) {
        options.headers['Authorization'] = `Bearer ${token}`;
    }

    if (data) {
        options.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(API_URL + endpoint, options);
        const result = await response.json();

        if (response.status === 401) {
            clearToken();
            window.location.href = '/soa-kehadiran-php/';
            return null;
        }

        if (!response.ok) {
            throw new Error(result.error || 'API Error');
        }

        return result;
    } catch (error) {
        showAlert(error.message, 'error');
        return null;
    }
}
