import api from '../lib/axios';

export interface User {
  id: string;
  name: string;
  email: string;
  role: string;
  property_name?: string;
  total_rooms_capacity?: number;
  total_beds_capacity?: number;
}

export interface AuthResponse {
  success: boolean;
  message: string;
  data: {
    admin?: User;
    user?: User;
    token: string;
    token_type: string;
  };
}

export const authService = {
  async login(email: string, password: string): Promise<AuthResponse> {
    const response = await api.post<AuthResponse>('/auth/login', { email, password });
    if (response.data.success) {
      localStorage.setItem('auth_token', response.data.data.token);
      const user = response.data.data.admin || response.data.data.user;
      localStorage.setItem('bhousekeeper_current_user', JSON.stringify(user));
    }
    return response.data;
  },

  async register(name: string, email: string, password: string, password_confirmation: string): Promise<AuthResponse> {
    const response = await api.post<AuthResponse>('/auth/register', { 
      name, 
      email, 
      password, 
      password_confirmation: password // API usually expects 'password_confirmation' matching 'password'
    });
    if (response.data.success) {
      localStorage.setItem('auth_token', response.data.data.token);
      const user = response.data.data.admin || response.data.data.user;
      localStorage.setItem('bhousekeeper_current_user', JSON.stringify(user));
    }
    return response.data;
  },

  async updateProfile(data: Partial<User>): Promise<User> {
    const response = await api.put('/auth/profile', data);
    if (response.data.success) {
      const updatedUser = response.data.data.user;
      localStorage.setItem('bhousekeeper_current_user', JSON.stringify(updatedUser));
      return updatedUser;
    }
    throw new Error(response.data.message);
  },

  async logout(): Promise<void> {
    try {
      await api.post('/auth/logout');
    } catch (error) {
      console.error('Logout error', error);
    } finally {
      localStorage.removeItem('auth_token');
      localStorage.removeItem('bhousekeeper_current_user');
    }
  },

  getCurrentUser(): User | null {
    const userStr = localStorage.getItem('bhousekeeper_current_user');
    return userStr ? JSON.parse(userStr) : null;
  },

  isAuthenticated(): boolean {
    return !!localStorage.getItem('auth_token');
  }
};
