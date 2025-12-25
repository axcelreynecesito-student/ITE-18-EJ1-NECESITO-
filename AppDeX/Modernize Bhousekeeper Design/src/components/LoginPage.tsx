import { useState, useEffect } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { Home, Mail, Lock, ArrowLeft, Eye, EyeOff, User, CheckCircle, AlertCircle } from 'lucide-react';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Checkbox } from './ui/checkbox';

interface LoginPageProps {
  onLogin: (success: boolean) => void;
  onBack: () => void;
}

interface User {
  name: string;
  email: string;
  password: string;
}

export default function LoginPage({ onLogin, onBack }: LoginPageProps) {
  const [mode, setMode] = useState<'login' | 'signup'>('login');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [name, setName] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);
  const [rememberMe, setRememberMe] = useState(false);
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');

  // Load users from localStorage
  const getUsers = (): User[] => {
    const users = localStorage.getItem('bhousekeeper_users');
    return users ? JSON.parse(users) : [];
  };

  // Save users to localStorage
  const saveUsers = (users: User[]) => {
    localStorage.setItem('bhousekeeper_users', JSON.stringify(users));
  };

  // Initialize with default admin account if no users exist
  useEffect(() => {
    const users = getUsers();
    if (users.length === 0) {
      saveUsers([
        { name: 'Admin User', email: 'admin@example.com', password: 'password123' }
      ]);
    }
  }, []);

  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    setIsLoading(true);

    // Simulate network delay
    setTimeout(() => {
      const users = getUsers();
      const user = users.find(u => u.email === email && u.password === password);

      if (user) {
        if (rememberMe) {
          localStorage.setItem('bhousekeeper_remembered_user', email);
        }
        localStorage.setItem('bhousekeeper_current_user', JSON.stringify(user));
        setIsLoading(false);
        onLogin(true);
      } else {
        setError('Invalid email or password');
        setIsLoading(false);
      }
    }, 1500);
  };

  const handleSignup = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    setSuccess('');
    setIsLoading(true);

    // Validation
    if (password !== confirmPassword) {
      setError('Passwords do not match');
      setIsLoading(false);
      return;
    }

    if (password.length < 6) {
      setError('Password must be at least 6 characters');
      setIsLoading(false);
      return;
    }

    if (name.length < 2) {
      setError('Please enter your full name');
      setIsLoading(false);
      return;
    }

    // Simulate network delay
    setTimeout(() => {
      const users = getUsers();
      
      // Check if email already exists
      if (users.some(u => u.email === email)) {
        setError('Email already registered. Please log in.');
        setIsLoading(false);
        return;
      }

      // Add new user
      const newUser: User = { name, email, password };
      saveUsers([...users, newUser]);

      setSuccess('Account created successfully! Redirecting to login...');
      setIsLoading(false);

      // Switch to login after 2 seconds
      setTimeout(() => {
        setMode('login');
        setSuccess('');
        setPassword('');
        setConfirmPassword('');
        setName('');
      }, 2000);
    }, 1500);
  };

  const switchMode = () => {
    setMode(mode === 'login' ? 'signup' : 'login');
    setError('');
    setSuccess('');
    setPassword('');
    setConfirmPassword('');
    setName('');
  };

  return (
    <div className="min-h-screen bg-gradient-to-br from-[#C0DFD9] via-[#BCCBC9] to-[#AABBB6] flex items-center justify-center p-4 relative overflow-hidden">
      {/* Animated Background */}
      <div className="absolute inset-0">
        <motion.div
          className="absolute top-0 right-0 w-[500px] h-[500px] bg-[#E9ECE6]/40 rounded-full blur-3xl"
          animate={{
            scale: [1, 1.2, 1],
            opacity: [0.4, 0.6, 0.4],
          }}
          transition={{
            duration: 8,
            repeat: Infinity,
            ease: "easeInOut"
          }}
        />
        <motion.div
          className="absolute bottom-0 left-0 w-[600px] h-[600px] bg-white/30 rounded-full blur-3xl"
          animate={{
            scale: [1.2, 1, 1.2],
            opacity: [0.6, 0.4, 0.6],
          }}
          transition={{
            duration: 10,
            repeat: Infinity,
            ease: "easeInOut"
          }}
        />
      </div>

      {/* Back Button */}
      <motion.button
        initial={{ opacity: 0, x: -20 }}
        animate={{ opacity: 1, x: 0 }}
        onClick={onBack}
        className="absolute top-6 left-6 z-20 flex items-center gap-2 text-[#545B5A] hover:text-[#AABBB6] transition-colors"
      >
        <ArrowLeft className="w-5 h-5" />
        <span>Back</span>
      </motion.button>

      {/* Login/Signup Card */}
      <motion.div
        initial={{ opacity: 0, scale: 0.9 }}
        animate={{ opacity: 1, scale: 1 }}
        transition={{ duration: 0.5 }}
        className="relative z-10 w-full max-w-5xl bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl overflow-hidden mx-auto mt-20"
      >
        <div className="grid lg:grid-cols-2">
          {/* Left Side - Branding */}
          <motion.div
            initial={{ opacity: 0, x: -50 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ duration: 0.6, delay: 0.2 }}
            className="relative p-12 bg-gradient-to-br from-[#a8c0f0] to-[#c5a8f0] flex flex-col justify-center items-center text-white overflow-hidden"
          >
            {/* Modern Gradient Orbs */}
            <div className="absolute inset-0">
              <motion.div
                className="absolute top-10 left-10 w-64 h-64 bg-white/10 rounded-full blur-3xl"
                animate={{
                  scale: [1, 1.3, 1],
                  x: [0, 30, 0],
                  y: [0, -20, 0],
                }}
                transition={{
                  duration: 8,
                  repeat: Infinity,
                  ease: "easeInOut"
                }}
              />
              <motion.div
                className="absolute bottom-10 right-10 w-80 h-80 bg-purple-400/20 rounded-full blur-3xl"
                animate={{
                  scale: [1.2, 1, 1.2],
                  x: [0, -40, 0],
                  y: [0, 30, 0],
                }}
                transition={{
                  duration: 10,
                  repeat: Infinity,
                  ease: "easeInOut"
                }}
              />
              <motion.div
                className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-blue-300/10 rounded-full blur-3xl"
                animate={{
                  scale: [1, 1.4, 1],
                  rotate: [0, 180, 360],
                }}
                transition={{
                  duration: 15,
                  repeat: Infinity,
                  ease: "linear"
                }}
              />
            </div>

            <div className="relative z-10 text-center">
              <motion.div
                initial={{ scale: 0 }}
                animate={{ scale: 1 }}
                transition={{ duration: 0.5, delay: 0.4, type: "spring" }}
                className="w-24 h-24 bg-white/20 backdrop-blur-sm rounded-3xl flex items-center justify-center mb-8 mx-auto shadow-2xl"
              >
                <Home className="w-12 h-12 text-white" />
              </motion.div>

              <motion.h1
                initial={{ opacity: 0, y: 20 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.5, delay: 0.6 }}
                className="text-5xl mb-4"
              >
                AppDeX
              </motion.h1>

              <motion.p
                initial={{ opacity: 0, y: 20 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.5, delay: 0.8 }}
                className="text-xl text-white/90 mb-12 max-w-md mx-auto leading-relaxed"
              >
                Streamline your boarding house operations with modern management tools
              </motion.p>

              {/* Modern Stats Cards */}
              <div className="grid grid-cols-3 gap-6 max-w-lg mx-auto">
                {[
                  { label: "Properties", value: "48+", icon: "🏠" },
                  { label: "Active Users", value: "124", icon: "👥" },
                  { label: "Success Rate", value: "99%", icon: "⭐" }
                ].map((stat, index) => (
                  <motion.div
                    key={index}
                    initial={{ opacity: 0, y: 30 }}
                    animate={{ opacity: 1, y: 0 }}
                    transition={{ duration: 0.5, delay: 1 + (index * 0.15) }}
                    whileHover={{ scale: 1.05, y: -5 }}
                    className="bg-white/15 backdrop-blur-md rounded-2xl p-5 border border-white/20 shadow-xl"
                  >
                    <motion.div
                      initial={{ scale: 0 }}
                      animate={{ scale: 1 }}
                      transition={{ duration: 0.5, delay: 1.2 + (index * 0.15), type: "spring" }}
                      className="text-3xl mb-2"
                    >
                      {stat.icon}
                    </motion.div>
                    <div className="text-2xl mb-1">{stat.value}</div>
                    <div className="text-sm text-white/80">{stat.label}</div>
                  </motion.div>
                ))}
              </div>
            </div>
          </motion.div>

          {/* Right Side - Login/Signup Form */}
          <motion.div
            initial={{ opacity: 0, x: 50 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ duration: 0.6, delay: 0.2 }}
            className="p-12 bg-[#352f44]"
          >
            <div className="max-w-md mx-auto">
              <AnimatePresence mode="wait">
                {mode === 'login' ? (
                  <motion.div
                    key="login"
                    initial={{ opacity: 0, x: 20 }}
                    animate={{ opacity: 1, x: 0 }}
                    exit={{ opacity: 0, x: -20 }}
                    transition={{ duration: 0.3 }}
                  >
                    <h2 className="text-3xl text-white mb-2">Log In</h2>
                    <p className="text-white/60 mb-8">
                      Enter your credentials to access your account
                    </p>

                    {/* Error Message */}
                    {error && (
                      <motion.div
                        initial={{ opacity: 0, y: -10 }}
                        animate={{ opacity: 1, y: 0 }}
                        className="mb-4 p-3 bg-red-500/10 border border-red-500/20 rounded-xl flex items-center gap-2 text-red-400"
                      >
                        <AlertCircle className="w-5 h-5" />
                        <span className="text-sm">{error}</span>
                      </motion.div>
                    )}

                    <form onSubmit={handleLogin} className="space-y-6">
                      {/* Email Field */}
                      <div>
                        <label className="block text-white/80 mb-2">Email Address</label>
                        <div className="relative">
                          <Mail className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                          <Input
                            type="email"
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                            placeholder="you@example.com"
                            className="w-full pl-12 bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-[#a8c0f0] focus:ring-[#a8c0f0]/20 rounded-xl h-12"
                            required
                          />
                        </div>
                      </div>

                      {/* Password Field */}
                      <div>
                        <label className="block text-white/80 mb-2">Password</label>
                        <div className="relative">
                          <Lock className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                          <Input
                            type={showPassword ? "text" : "password"}
                            value={password}
                            onChange={(e) => setPassword(e.target.value)}
                            placeholder="••••••••"
                            className="w-full pl-12 pr-12 bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-[#a8c0f0] focus:ring-[#a8c0f0]/20 rounded-xl h-12"
                            required
                          />
                          <button
                            type="button"
                            onClick={() => setShowPassword(!showPassword)}
                            className="absolute right-4 top-1/2 -translate-y-1/2 text-white/40 hover:text-white/60 transition-colors"
                          >
                            {showPassword ? <EyeOff className="w-5 h-5" /> : <Eye className="w-5 h-5" />}
                          </button>
                        </div>
                      </div>

                      {/* Remember Me & Forgot Password */}
                      <div className="flex items-center justify-between">
                        <div className="flex items-center gap-2">
                          <Checkbox
                            id="remember"
                            checked={rememberMe}
                            onCheckedChange={(checked) => setRememberMe(checked as boolean)}
                            className="border-white/20 data-[state=checked]:bg-[#a8c0f0] data-[state=checked]:border-[#a8c0f0]"
                          />
                          <label htmlFor="remember" className="text-white/60 cursor-pointer">
                            Remember me
                          </label>
                        </div>
                        <button type="button" className="text-[#a8c0f0] hover:underline text-sm">
                          Forgot password?
                        </button>
                      </div>

                      {/* Submit Button */}
                      <Button
                        type="submit"
                        disabled={isLoading}
                        className="w-full bg-gradient-to-r from-[#a8c0f0] to-[#c5a8f0] hover:opacity-90 text-white h-12 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-[1.02]"
                      >
                        {isLoading ? (
                          <motion.div
                            animate={{ rotate: 360 }}
                            transition={{ duration: 1, repeat: Infinity, ease: "linear" }}
                            className="w-5 h-5 border-2 border-white border-t-transparent rounded-full"
                          />
                        ) : (
                          "Log In"
                        )}
                      </Button>

                      {/* Sign Up Link */}
                      <div className="text-center text-white/60">
                        Don't have an account?{' '}
                        <button 
                          type="button" 
                          onClick={switchMode}
                          className="text-[#a8c0f0] hover:underline"
                        >
                          Sign up
                        </button>
                      </div>

                      {/* Demo Credentials */}
                      <div className="mt-6 p-4 bg-blue-500/10 border border-blue-500/20 rounded-xl">
                        <div className="text-sm text-blue-300 mb-2">Demo Credentials:</div>
                        <div className="text-xs text-blue-200/80">
                          Email: admin@example.com<br />
                          Password: password123
                        </div>
                      </div>
                    </form>
                  </motion.div>
                ) : (
                  <motion.div
                    key="signup"
                    initial={{ opacity: 0, x: 20 }}
                    animate={{ opacity: 1, x: 0 }}
                    exit={{ opacity: 0, x: -20 }}
                    transition={{ duration: 0.3 }}
                  >
                    <h2 className="text-3xl text-white mb-2">Sign Up</h2>
                    <p className="text-white/60 mb-8">
                      Create your account to get started
                    </p>

                    {/* Error Message */}
                    {error && (
                      <motion.div
                        initial={{ opacity: 0, y: -10 }}
                        animate={{ opacity: 1, y: 0 }}
                        className="mb-4 p-3 bg-red-500/10 border border-red-500/20 rounded-xl flex items-center gap-2 text-red-400"
                      >
                        <AlertCircle className="w-5 h-5" />
                        <span className="text-sm">{error}</span>
                      </motion.div>
                    )}

                    {/* Success Message */}
                    {success && (
                      <motion.div
                        initial={{ opacity: 0, y: -10 }}
                        animate={{ opacity: 1, y: 0 }}
                        className="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-xl flex items-center gap-2 text-green-400"
                      >
                        <CheckCircle className="w-5 h-5" />
                        <span className="text-sm">{success}</span>
                      </motion.div>
                    )}

                    <form onSubmit={handleSignup} className="space-y-6">
                      {/* Name Field */}
                      <div>
                        <label className="block text-white/80 mb-2">Full Name</label>
                        <div className="relative">
                          <User className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                          <Input
                            type="text"
                            value={name}
                            onChange={(e) => setName(e.target.value)}
                            placeholder="John Doe"
                            className="w-full pl-12 bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-[#a8c0f0] focus:ring-[#a8c0f0]/20 rounded-xl h-12"
                            required
                          />
                        </div>
                      </div>

                      {/* Email Field */}
                      <div>
                        <label className="block text-white/80 mb-2">Email Address</label>
                        <div className="relative">
                          <Mail className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                          <Input
                            type="email"
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                            placeholder="you@example.com"
                            className="w-full pl-12 bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-[#a8c0f0] focus:ring-[#a8c0f0]/20 rounded-xl h-12"
                            required
                          />
                        </div>
                      </div>

                      {/* Password Field */}
                      <div>
                        <label className="block text-white/80 mb-2">Password</label>
                        <div className="relative">
                          <Lock className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                          <Input
                            type={showPassword ? "text" : "password"}
                            value={password}
                            onChange={(e) => setPassword(e.target.value)}
                            placeholder="••••••••"
                            className="w-full pl-12 pr-12 bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-[#a8c0f0] focus:ring-[#a8c0f0]/20 rounded-xl h-12"
                            required
                          />
                          <button
                            type="button"
                            onClick={() => setShowPassword(!showPassword)}
                            className="absolute right-4 top-1/2 -translate-y-1/2 text-white/40 hover:text-white/60 transition-colors"
                          >
                            {showPassword ? <EyeOff className="w-5 h-5" /> : <Eye className="w-5 h-5" />}
                          </button>
                        </div>
                      </div>

                      {/* Confirm Password Field */}
                      <div>
                        <label className="block text-white/80 mb-2">Confirm Password</label>
                        <div className="relative">
                          <Lock className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                          <Input
                            type={showConfirmPassword ? "text" : "password"}
                            value={confirmPassword}
                            onChange={(e) => setConfirmPassword(e.target.value)}
                            placeholder="••••••••"
                            className="w-full pl-12 pr-12 bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-[#a8c0f0] focus:ring-[#a8c0f0]/20 rounded-xl h-12"
                            required
                          />
                          <button
                            type="button"
                            onClick={() => setShowConfirmPassword(!showConfirmPassword)}
                            className="absolute right-4 top-1/2 -translate-y-1/2 text-white/40 hover:text-white/60 transition-colors"
                          >
                            {showConfirmPassword ? <EyeOff className="w-5 h-5" /> : <Eye className="w-5 h-5" />}
                          </button>
                        </div>
                      </div>

                      {/* Submit Button */}
                      <Button
                        type="submit"
                        disabled={isLoading}
                        className="w-full bg-gradient-to-r from-[#a8c0f0] to-[#c5a8f0] hover:opacity-90 text-white h-12 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-[1.02]"
                      >
                        {isLoading ? (
                          <motion.div
                            animate={{ rotate: 360 }}
                            transition={{ duration: 1, repeat: Infinity, ease: "linear" }}
                            className="w-5 h-5 border-2 border-white border-t-transparent rounded-full"
                          />
                        ) : (
                          "Create Account"
                        )}
                      </Button>

                      {/* Login Link */}
                      <div className="text-center text-white/60">
                        Already have an account?{' '}
                        <button 
                          type="button" 
                          onClick={switchMode}
                          className="text-[#a8c0f0] hover:underline"
                        >
                          Log in
                        </button>
                      </div>
                    </form>
                  </motion.div>
                )}
              </AnimatePresence>
            </div>
          </motion.div>
        </div>
      </motion.div>
    </div>
  );
}