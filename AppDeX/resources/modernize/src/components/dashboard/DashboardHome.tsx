import { useState, useEffect } from 'react';
import { motion } from 'motion/react';
import {
  Users,
  Bed,
  DollarSign,
  TrendingUp,
  ArrowUp,
  ArrowDown,
  Settings,
  Building
} from 'lucide-react';
import { useData } from '../../context/DataContext';
import { authService, User } from '../../services/authService';
import { Button } from '../ui/button';
import { Input } from '../ui/input';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '../ui/dialog';

export default function DashboardHome() {
  const { rooms, boarders, invoices, payments } = useData();
  const [user, setUser] = useState<User | null>(null);
  const [showPropertySettings, setShowPropertySettings] = useState(false);
  const [propertySettings, setPropertySettings] = useState({
    property_name: '',
    total_rooms_capacity: '',
    total_beds_capacity: ''
  });

  useEffect(() => {
    const currentUser = authService.getCurrentUser();
    setUser(currentUser);
    if (currentUser) {
      setPropertySettings({
        property_name: currentUser.property_name || '',
        total_rooms_capacity: currentUser.total_rooms_capacity?.toString() || '0',
        total_beds_capacity: currentUser.total_beds_capacity?.toString() || '0'
      });
    }
  }, []);

  const handleUpdateProperty = async () => {
    try {
      const updatedUser = await authService.updateProfile({
        property_name: propertySettings.property_name,
        total_rooms_capacity: parseInt(propertySettings.total_rooms_capacity) || 0,
        total_beds_capacity: parseInt(propertySettings.total_beds_capacity) || 0
      });
      setUser(updatedUser);
      setShowPropertySettings(false);
    } catch (error) {
      console.error('Failed to update property settings', error);
    }
  };

  // Calculate real-time statistics
  const totalRooms = rooms.length;
  const totalBeds = rooms.reduce((sum, r) => sum + r.totalBeds, 0);
  const occupiedBeds = rooms.reduce((sum, r) => sum + r.occupiedBeds, 0);
  const availableBeds = totalBeds - occupiedBeds;
  const activeBoarders = boarders.filter(b => b.status === 'active').length;
  const monthlyRevenue = boarders.filter(b => b.status === 'active').reduce((sum, b) => sum + b.rentAmount, 0);
  const paidInvoices = invoices.filter(i => i.status === 'paid').length;
  const unpaidInvoices = invoices.filter(i => i.status !== 'paid').length;
  
  // Stats for cards
  const occupancyRate = totalBeds > 0 ? Math.round((occupiedBeds / totalBeds) * 100) : 0;
  const collectionRate = invoices.length > 0 ? Math.round((paidInvoices / invoices.length) * 100) : 0;
  const avgRevenuePerBed = occupiedBeds > 0 ? Math.round(monthlyRevenue / occupiedBeds) : 0;

  // Compare actual vs target capacity
  const targetRooms = user?.total_rooms_capacity || 0;
  const targetBeds = user?.total_beds_capacity || 0;

  const stats = [
    { label: 'Total Rooms Created', value: totalRooms, change: 0, trend: 'neutral' as const },
    { label: 'Total Beds Created', value: totalBeds, change: 0, trend: 'neutral' as const },
    { label: 'Occupied Beds', value: occupiedBeds, change: occupiedBeds, trend: 'up' as const },
    { label: 'Available Beds', value: availableBeds, change: -availableBeds, trend: 'down' as const },
    { label: 'Active Boarders', value: activeBoarders, change: activeBoarders, trend: 'up' as const },
    { label: 'Monthly Revenue', value: `₱${monthlyRevenue.toLocaleString()}`, change: `${collectionRate}%`, trend: 'up' as const },
    { label: 'Paid Invoices', value: paidInvoices, change: paidInvoices, trend: 'up' as const },
    { label: 'Unpaid Invoices', value: unpaidInvoices, change: -unpaidInvoices, trend: unpaidInvoices > 0 ? 'down' as const : 'neutral' as const },
  ];

  // Get recent activity from payments and boarders
  const recentActivity = [
    ...payments.slice(0, 3).map(p => ({
      date: p.paymentDate,
      time: new Date(p.paymentDate).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }),
      activity: 'Payment received',
      details: `${p.boarderName} - ₱${p.amount} (${p.receiptNumber})`
    })),
    ...boarders.filter(b => b.status === 'active').slice(0, 2).map(b => ({
      date: b.moveInDate,
      time: new Date(b.moveInDate).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }),
      activity: 'Boarder registered',
      details: `${b.name} - Room ${b.room}, Bed ${b.bed}`
    }))
  ].sort((a, b) => new Date(b.date).getTime() - new Date(a.date).getTime()).slice(0, 5);

  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      className="p-8"
    >
      {/* Stats Grid - Modern Excel style */}
      <div className="mb-8">
        <h2 className="text-xl mb-4 text-gray-800">Summary Statistics</h2>
        <div className="overflow-hidden rounded-xl border border-gray-200 shadow-sm">
          <table className="w-full">
            <thead>
              <tr className="bg-gradient-to-r from-[#217346] to-[#1a5c37]">
                <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">Metric</th>
                <th className="px-6 py-4 text-right text-sm text-white border-r border-white/10">Value</th>
                <th className="px-6 py-4 text-right text-sm text-white border-r border-white/10">Change</th>
                <th className="px-6 py-4 text-center text-sm text-white">Trend</th>
              </tr>
            </thead>
            <tbody>
              {stats.map((stat, index) => (
                <motion.tr
                  key={index}
                  initial={{ opacity: 0, x: -20 }}
                  animate={{ opacity: 1, x: 0 }}
                  transition={{ delay: index * 0.05 }}
                  className={`${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'} hover:bg-blue-50 transition-colors`}
                >
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{stat.label}</td>
                  <td className="px-6 py-3 text-sm text-right text-gray-800 border-r border-gray-100">{stat.value}</td>
                  <td className="px-6 py-3 text-sm text-right border-r border-gray-100">
                    <span className={stat.trend === 'up' ? 'text-green-600' : stat.trend === 'down' ? 'text-red-600' : 'text-gray-600'}>
                      {typeof stat.change === 'number' && stat.change > 0 ? '+' : ''}{stat.change}
                    </span>
                  </td>
                  <td className="px-6 py-3 text-center">
                    {stat.trend === 'up' ? (
                      <span className="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-lg">
                        <ArrowUp className="w-4 h-4" />
                      </span>
                    ) : stat.trend === 'down' ? (
                      <span className="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-700 rounded-lg">
                        <ArrowDown className="w-4 h-4" />
                      </span>
                    ) : (
                      <span className="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-700 rounded-lg">
                        -
                      </span>
                    )}
                  </td>
                </motion.tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {/* Recent Activity - Modern Excel style */}
      <div>
        <h2 className="text-xl mb-4 text-gray-800">Recent Activity Log</h2>
        <div className="overflow-hidden rounded-xl border border-gray-200 shadow-sm">
          <table className="w-full">
            <thead>
              <tr className="bg-gradient-to-r from-[#217346] to-[#1a5c37]">
                <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10 w-32">Date</th>
                <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10 w-28">Time</th>
                <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">Activity</th>
                <th className="px-6 py-4 text-left text-sm text-white">Details</th>
              </tr>
            </thead>
            <tbody>
              {recentActivity.map((activity, index) => (
                <motion.tr
                  key={index}
                  initial={{ opacity: 0, x: -20 }}
                  animate={{ opacity: 1, x: 0 }}
                  transition={{ delay: index * 0.05 }}
                  className={`${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'} hover:bg-blue-50 transition-colors`}
                >
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{new Date(activity.date).toLocaleDateString()}</td>
                  <td className="px-6 py-3 text-sm text-gray-600 border-r border-gray-100">{activity.time}</td>
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{activity.activity}</td>
                  <td className="px-6 py-3 text-sm text-gray-600">{activity.details}</td>
                </motion.tr>
              ))}
              {recentActivity.length === 0 && (
                <tr>
                  <td colSpan={4} className="px-6 py-8 text-center text-sm text-gray-500">
                    No recent activity to display
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Quick Stats Cards */}
      <div className="grid grid-cols-4 gap-4 mt-8">
        {[
          { label: 'Occupancy Rate', value: `${occupancyRate}%`, icon: Bed, color: 'from-blue-500 to-blue-600' },
          { label: 'Collection Rate', value: `${collectionRate}%`, icon: DollarSign, color: 'from-green-500 to-green-600' },
          { label: 'Avg Revenue/Bed', value: `₱${avgRevenuePerBed}`, icon: TrendingUp, color: 'from-purple-500 to-purple-600' },
          { label: 'Active Leases', value: activeBoarders, icon: Users, color: 'from-orange-500 to-orange-600' },
        ].map((item, index) => (
          <motion.div
            key={index}
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.4 + (index * 0.1) }}
            whileHover={{ y: -4, scale: 1.02 }}
            className="bg-white rounded-xl p-6 shadow-md border border-gray-200 hover:shadow-lg transition-all"
          >
            <div className="flex items-center gap-3 mb-3">
              <div className={`w-12 h-12 bg-gradient-to-br ${item.color} rounded-xl flex items-center justify-center shadow-lg`}>
                <item.icon className="w-6 h-6 text-white" />
              </div>
              <div className="text-3xl text-gray-800">{item.value}</div>
            </div>
            <div className="text-sm text-gray-600">{item.label}</div>
          </motion.div>
        ))}
      </div>

      {/* Property Settings Dialog */}
      <Dialog open={showPropertySettings} onOpenChange={setShowPropertySettings}>
        <DialogContent className="bg-white rounded-2xl max-w-md">
          <DialogHeader>
            <DialogTitle className="text-xl">Edit Property Details</DialogTitle>
          </DialogHeader>
          <div className="space-y-4">
            <div>
              <label className="block text-sm mb-2 text-gray-700">Property Name</label>
              <Input
                type="text"
                value={propertySettings.property_name}
                onChange={(e) => setPropertySettings({ ...propertySettings, property_name: e.target.value })}
                className="rounded-lg"
                placeholder="My Boarding House"
              />
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div>
                <label className="block text-sm mb-2 text-gray-700">Total Rooms in Property</label>
                <Input
                  type="number"
                  value={propertySettings.total_rooms_capacity}
                  onChange={(e) => setPropertySettings({ ...propertySettings, total_rooms_capacity: e.target.value })}
                  className="rounded-lg"
                  placeholder="e.g. 10"
                />
              </div>
              <div>
                <label className="block text-sm mb-2 text-gray-700">Total Beds in Property</label>
                <Input
                  type="number"
                  value={propertySettings.total_beds_capacity}
                  onChange={(e) => setPropertySettings({ ...propertySettings, total_beds_capacity: e.target.value })}
                  className="rounded-lg"
                  placeholder="e.g. 20"
                />
              </div>
            </div>
            <div className="flex gap-3 pt-4">
              <Button
                onClick={handleUpdateProperty}
                className="flex-1 bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 rounded-lg"
              >
                Save Changes
              </Button>
              <Button
                variant="outline"
                onClick={() => setShowPropertySettings(false)}
                className="flex-1 rounded-lg"
              >
                Cancel
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>
    </motion.div>
  );
}
