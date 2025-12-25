import { motion } from 'motion/react';
import { Home, Users, FileText, CreditCard, TrendingUp, Bed, Calendar, DollarSign } from 'lucide-react';
import { Button } from './ui/button';

interface LandingPageProps {
  onGetStarted: () => void;
}

export default function LandingPage({ onGetStarted }: LandingPageProps) {
  const scrollToSection = (sectionId: string) => {
    const element = document.getElementById(sectionId);
    if (element) {
      element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  };

  return (
    <div className="min-h-screen bg-gradient-to-br from-[#C0DFD9] via-[#BCCBC9] to-[#AABBB6] relative overflow-hidden">
      {/* Animated Background Elements */}
      <div className="absolute inset-0 overflow-hidden">
        <motion.div
          className="absolute top-20 right-20 w-64 h-64 bg-[#E9ECE6]/30 rounded-full blur-3xl"
          animate={{
            scale: [1, 1.2, 1],
            opacity: [0.3, 0.5, 0.3],
          }}
          transition={{
            duration: 8,
            repeat: Infinity,
            ease: "easeInOut"
          }}
        />
        <motion.div
          className="absolute bottom-20 left-20 w-96 h-96 bg-white/20 rounded-full blur-3xl"
          animate={{
            scale: [1.2, 1, 1.2],
            opacity: [0.5, 0.3, 0.5],
          }}
          transition={{
            duration: 10,
            repeat: Infinity,
            ease: "easeInOut"
          }}
        />
      </div>

      {/* Navigation */}
      <nav className="relative z-10 px-6 py-6">
        <div className="max-w-7xl mx-auto flex items-center justify-between">
          <motion.div
            initial={{ opacity: 0, x: -20 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ duration: 0.6 }}
            className="flex items-center gap-2"
          >
            <div className="w-10 h-10 bg-gradient-to-br from-[#545B5A] to-[#AABBB6] rounded-xl flex items-center justify-center shadow-lg">
              <Home className="w-6 h-6 text-white" />
            </div>
            <span className="text-2xl text-[#545B5A]">Bhousekeeper</span>
          </motion.div>

          <motion.div
            initial={{ opacity: 0, x: 20 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ duration: 0.6 }}
            className="flex items-center gap-6"
          >
            <a href="#features" className="text-[#545B5A] hover:text-[#AABBB6] transition-colors hidden sm:block">Features</a>
            <a href="#about" className="text-[#545B5A] hover:text-[#AABBB6] transition-colors hidden sm:block">About</a>
            <Button
              onClick={onGetStarted}
              className="bg-[#545B5A] text-white hover:bg-[#AABBB6] shadow-lg"
            >
              Get Started
            </Button>
          </motion.div>
        </div>
      </nav>

      {/* Hero Section */}
      <div className="relative z-10 max-w-7xl mx-auto px-6 py-20">
        <div className="grid lg:grid-cols-2 gap-12 items-center">
          {/* Left Content */}
          <div>
            <motion.h1
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.8, delay: 0.2 }}
              className="text-6xl text-[#545B5A] mb-6 leading-tight"
            >
              Manage Your Boarding House with Ease
            </motion.h1>
            
            <motion.p
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.8, delay: 0.4 }}
              className="text-xl text-[#545B5A]/80 mb-8 leading-relaxed"
            >
              Keep track of rooms, beds, boarders, and payments all in one simple place. Built for real boarding house owners who need real solutions.
            </motion.p>

            <motion.div
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.8, delay: 0.6 }}
              className="flex gap-4"
            >
              <Button
                onClick={onGetStarted}
                size="lg"
                className="bg-[#545B5A] text-white hover:bg-[#AABBB6] shadow-xl hover:shadow-2xl transition-all hover:scale-105"
              >
                Start Using Now
              </Button>
              <Button
                onClick={() => scrollToSection('features')}
                size="lg"
                variant="outline"
                className="bg-white/50 text-[#545B5A] border-2 border-[#AABBB6]/50 hover:bg-white/70 backdrop-blur-sm shadow-xl"
              >
                Learn More
              </Button>
            </motion.div>

            {/* Quick Stats */}
            <motion.div
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.8, delay: 0.8 }}
              className="mt-12 grid grid-cols-3 gap-6"
            >
              {[
                { number: "500+", label: "Rooms Managed" },
                { number: "1,200+", label: "Happy Boarders" },
                { number: "99%", label: "Satisfaction" }
              ].map((stat, i) => (
                <div key={i} className="text-[#545B5A]">
                  <div className="text-3xl mb-1">{stat.number}</div>
                  <div className="text-sm text-[#AABBB6]">{stat.label}</div>
                </div>
              ))}
            </motion.div>
          </div>

          {/* Right Illustration */}
          <motion.div
            initial={{ opacity: 0, scale: 0.8 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={{ duration: 1, delay: 0.4 }}
            className="relative"
          >
            <div className="relative w-full h-[500px] flex items-center justify-center">
              {/* Main Building Card */}
              <div className="relative z-10 w-80 h-80 bg-gradient-to-br from-white to-white/90 rounded-3xl shadow-2xl p-8">
                <div className="grid grid-cols-3 gap-4 h-full">
                  {[...Array(9)].map((_, i) => (
                    <motion.div
                      key={i}
                      initial={{ opacity: 0, scale: 0 }}
                      animate={{ opacity: 1, scale: 1 }}
                      transition={{ duration: 0.5, delay: 0.8 + (i * 0.1) }}
                      className="bg-gradient-to-br from-[#a8c0f0] to-[#c5a8f0] rounded-xl flex items-center justify-center shadow-lg"
                      whileHover={{ scale: 1.1, rotate: 5 }}
                    >
                      <Bed className="w-6 h-6 text-white" />
                    </motion.div>
                  ))}
                </div>
              </div>

              {/* Floating Card 1 - Revenue */}
              <motion.div
                className="absolute -left-4 top-20 bg-white/95 backdrop-blur-sm rounded-2xl p-4 shadow-2xl"
                animate={{
                  y: [0, -10, 0],
                }}
                transition={{
                  duration: 3,
                  repeat: Infinity,
                  ease: "easeInOut"
                }}
              >
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 bg-gradient-to-br from-[#7dd3a0] to-[#6bc492] rounded-full flex items-center justify-center">
                    <DollarSign className="w-5 h-5 text-white" />
                  </div>
                  <div>
                    <div className="text-xs text-gray-500">Monthly Revenue</div>
                    <div className="text-lg">₱18,620</div>
                  </div>
                </div>
              </motion.div>

              {/* Floating Card 2 - Boarders */}
              <motion.div
                className="absolute -right-4 bottom-20 bg-white/95 backdrop-blur-sm rounded-2xl p-4 shadow-2xl"
                animate={{
                  y: [0, 10, 0],
                }}
                transition={{
                  duration: 4,
                  repeat: Infinity,
                  ease: "easeInOut"
                }}
              >
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 bg-gradient-to-br from-[#f5c97a] to-[#f0b860] rounded-full flex items-center justify-center">
                    <Users className="w-5 h-5 text-white" />
                  </div>
                  <div>
                    <div className="text-xs text-gray-500">Active Boarders</div>
                    <div className="text-lg">124</div>
                  </div>
                </div>
              </motion.div>
            </div>
          </motion.div>
        </div>
      </div>

      {/* Features Section */}
      <div id="features" className="relative z-10 max-w-7xl mx-auto px-6 py-20">
        <motion.h2
          initial={{ opacity: 0, y: 30 }}
          whileInView={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8 }}
          viewport={{ once: true }}
          className="text-4xl text-white text-center mb-4"
        >
          Everything you need in one place
        </motion.h2>
        
        <motion.p
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8, delay: 0.2 }}
          viewport={{ once: true }}
          className="text-xl text-white/80 text-center mb-16 max-w-2xl mx-auto"
        >
          No complicated features. Just the tools you actually need to run your boarding house smoothly.
        </motion.p>

        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          {[
            {
              icon: Bed,
              title: "Room & Bed Tracking",
              description: "Keep tabs on every room and bed. See what's occupied, what's available, all at a glance.",
              color: "from-[#a8c0f0] to-[#c5a8f0]"
            },
            {
              icon: Users,
              title: "Boarder Management",
              description: "Store boarder info, track check-ins and check-outs. Everything organized in one spot.",
              color: "from-[#7dd3a0] to-[#6bc492]"
            },
            {
              icon: FileText,
              title: "Easy Invoicing",
              description: "Create invoices in seconds. Generate them one by one or all at once for the whole month.",
              color: "from-[#8bc5e8] to-[#6fb5dc]"
            },
            {
              icon: CreditCard,
              title: "Payment Tracking",
              description: "Record payments as they come in. Cash, bank transfer, e-wallet - track it all.",
              color: "from-[#f5c97a] to-[#f0b860]"
            },
            {
              icon: TrendingUp,
              title: "Simple Reports",
              description: "See how your boarding house is doing with clear charts and numbers that make sense.",
              color: "from-[#f5a097] to-[#f08a7f]"
            },
            {
              icon: Calendar,
              title: "Stay Organized",
              description: "Never miss rent day or forget who moved out. Keep everything running like clockwork.",
              color: "from-[#c5a8f0] to-[#b597e0]"
            }
          ].map((feature, index) => (
            <motion.div
              key={index}
              initial={{ opacity: 0, y: 30 }}
              whileInView={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.6, delay: index * 0.1 }}
              viewport={{ once: true }}
              whileHover={{ y: -8, scale: 1.02 }}
              className="bg-white/95 backdrop-blur-sm rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all"
            >
              <div className={`w-14 h-14 bg-gradient-to-br ${feature.color} rounded-xl flex items-center justify-center mb-4 shadow-lg`}>
                <feature.icon className="w-7 h-7 text-white" />
              </div>
              <h3 className="text-xl text-gray-800 mb-2">{feature.title}</h3>
              <p className="text-gray-600 leading-relaxed">{feature.description}</p>
            </motion.div>
          ))}
        </div>
      </div>

      {/* CTA Section */}
      <div className="relative z-10 max-w-7xl mx-auto px-6 py-20">
        <motion.div
          initial={{ opacity: 0, y: 30 }}
          whileInView={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8 }}
          viewport={{ once: true }}
          className="bg-white/95 backdrop-blur-sm rounded-3xl p-12 text-center shadow-2xl"
        >
          <h2 className="text-4xl text-gray-800 mb-4">Ready to get organized?</h2>
          <p className="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
            Join boarding house owners who've made their lives easier with Bhousekeeper
          </p>
          <Button
            onClick={onGetStarted}
            size="lg"
            className="bg-gradient-to-r from-[#ff7f5c] to-[#ff9f7f] text-white hover:opacity-90 shadow-xl hover:shadow-2xl transition-all hover:scale-105"
          >
            Get Started Now
          </Button>
        </motion.div>
      </div>

      {/* About Section */}
      <div id="about" className="relative z-10 max-w-7xl mx-auto px-6 py-20">
        <div className="grid lg:grid-cols-2 gap-12 items-center">
          {/* Left - Image/Illustration */}
          <motion.div
            initial={{ opacity: 0, x: -50 }}
            whileInView={{ opacity: 1, x: 0 }}
            transition={{ duration: 0.8 }}
            viewport={{ once: true }}
            className="relative"
          >
            <div className="bg-white/95 backdrop-blur-sm rounded-3xl p-8 shadow-2xl">
              <div className="grid grid-cols-2 gap-6">
                {[
                  { icon: Bed, label: "48 Rooms", color: "from-[#a8c0f0] to-[#c5a8f0]" },
                  { icon: Users, label: "124 Boarders", color: "from-[#7dd3a0] to-[#6bc492]" },
                  { icon: FileText, label: "Auto Invoicing", color: "from-[#8bc5e8] to-[#6fb5dc]" },
                  { icon: TrendingUp, label: "Analytics", color: "from-[#f5a097] to-[#f08a7f]" }
                ].map((item, i) => (
                  <motion.div
                    key={i}
                    initial={{ opacity: 0, scale: 0 }}
                    whileInView={{ opacity: 1, scale: 1 }}
                    transition={{ duration: 0.5, delay: 0.2 + (i * 0.1) }}
                    viewport={{ once: true }}
                    whileHover={{ scale: 1.05, rotate: 5 }}
                    className={`bg-gradient-to-br ${item.color} rounded-2xl p-8 flex flex-col items-center justify-center gap-3 shadow-lg`}
                  >
                    <item.icon className="w-10 h-10 text-white" />
                    <span className="text-white text-center">{item.label}</span>
                  </motion.div>
                ))}
              </div>
            </div>
          </motion.div>

          {/* Right - Content */}
          <motion.div
            initial={{ opacity: 0, x: 50 }}
            whileInView={{ opacity: 1, x: 0 }}
            transition={{ duration: 0.8 }}
            viewport={{ once: true }}
          >
            <h2 className="text-4xl text-white mb-6">Built by boarding house owners, for boarding house owners</h2>
            <p className="text-xl text-white/90 mb-6 leading-relaxed">
              We understand the challenges of managing a boarding house because we've been there. That's why we built Bhousekeeper - a simple, straightforward tool that handles all the daily tasks without the complexity.
            </p>
            <p className="text-xl text-white/90 mb-8 leading-relaxed">
              No more spreadsheets, no more notebooks, no more confusion. Just clean, organized data that helps you run your business better.
            </p>
            <div className="space-y-4">
              {[
                "✓ No credit card required to start",
                "✓ Your data stays on your device",
                "✓ Simple interface, no learning curve",
                "✓ Export your data anytime"
              ].map((item, i) => (
                <motion.div
                  key={i}
                  initial={{ opacity: 0, x: 20 }}
                  whileInView={{ opacity: 1, x: 0 }}
                  transition={{ duration: 0.5, delay: 0.2 + (i * 0.1) }}
                  viewport={{ once: true }}
                  className="flex items-center gap-3 text-white/90 text-lg"
                >
                  {item}
                </motion.div>
              ))}
            </div>
          </motion.div>
        </div>
      </div>

      {/* Footer */}
      <div className="relative z-10 border-t border-white/20 mt-20">
        <div className="max-w-7xl mx-auto px-6 py-8">
          <div className="flex flex-col md:flex-row items-center justify-between gap-4">
            <div className="flex items-center gap-2">
              <div className="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                <Home className="w-5 h-5 text-white" />
              </div>
              <span className="text-white">© 2025 Bhousekeeper. All rights reserved.</span>
            </div>
            <div className="flex gap-6 text-white/80">
              <button className="hover:text-white transition-colors">Privacy</button>
              <button className="hover:text-white transition-colors">Terms</button>
              <button className="hover:text-white transition-colors">Contact</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}