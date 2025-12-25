import { motion } from 'motion/react';
import { TrendingUp, DollarSign, Users, Bed, AlertCircle } from 'lucide-react';
import { BarChart, Bar, LineChart, Line, PieChart, Pie, Cell, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts';
import { useData } from '../../context/DataContext';

export default function AnalyticsView() {
  const { rooms, boarders, invoices, payments, advancedPayments } = useData();

  // Calculate statistics
  const totalRooms = rooms.length;
  const totalBeds = rooms.reduce((sum, r) => sum + r.totalBeds, 0);
  const occupiedBeds = rooms.reduce((sum, r) => sum + r.occupiedBeds, 0);
  const occupancyRate = totalBeds > 0 ? Math.round((occupiedBeds / totalBeds) * 100) : 0;
  
  const activeBoarders = boarders.filter(b => b.status === 'active').length;
  
  // Calculate total revenue from both standard payments and advanced payments
  // Note: Standard payments that are "applied" from advanced payments (method='advanced_payment') 
  // are NOT cash received (it was already received). We should exclude them to avoid double counting if we sum up original advanced payments.
  // OR, simpler: Sum all payments EXCEPT 'advanced_payment' method, AND sum all AdvancedPayments.
  const cashPayments = payments.filter(p => p.method !== 'advanced_payment').reduce((sum, p) => sum + p.amount, 0);
  const cashAdvanced = advancedPayments.filter(p => p.status !== 'refunded').reduce((sum, p) => sum + p.amount, 0);
  const totalRevenue = cashPayments + cashAdvanced;

  const pendingAmount = invoices.filter(i => i.status !== 'paid').reduce((sum, i) => sum + i.amount, 0);
  const paidInvoices = invoices.filter(i => i.status === 'paid').length;
  const unpaidInvoices = invoices.filter(i => i.status === 'unpaid').length;
  const overdueInvoices = invoices.filter(i => i.status === 'overdue').length;
  const collectionRate = invoices.length > 0 ? Math.round((paidInvoices / invoices.length) * 100) : 0;
  
  // Room occupancy data
  const roomOccupancyData = rooms.map(room => ({
    name: `Room ${room.number}`,
    occupied: room.occupiedBeds,
    available: room.totalBeds - room.occupiedBeds,
    total: room.totalBeds
  }));

  // Revenue trend (monthly)
  const getMonthlyRevenue = () => {
    const monthlyData: { [key: string]: number } = {};
    
    // Add standard payments (excluding applied credits)
    payments.filter(p => p.method !== 'advanced_payment').forEach(payment => {
      const month = new Date(payment.paymentDate).toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
      monthlyData[month] = (monthlyData[month] || 0) + payment.amount;
    });

    // Add advanced payments
    advancedPayments.forEach(payment => {
      const month = new Date(payment.paymentDate).toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
      monthlyData[month] = (monthlyData[month] || 0) + payment.amount;
    });

    return Object.entries(monthlyData).map(([month, amount]) => ({ month, amount })).slice(-6);
  };

  const revenueTrendData = getMonthlyRevenue();

  // Payment methods distribution
  const paymentMethodsData = [
    { name: 'Cash', value: payments.filter(p => p.method === 'cash').length + advancedPayments.filter(p => p.method === 'cash').length },
    { name: 'Bank Transfer', value: payments.filter(p => p.method === 'bank-transfer').length + advancedPayments.filter(p => p.method === 'bank-transfer').length },
    { name: 'GCash', value: payments.filter(p => p.method === 'gcash').length + advancedPayments.filter(p => p.method === 'gcash').length },
    { name: 'PayMaya', value: payments.filter(p => p.method === 'paymaya').length + advancedPayments.filter(p => p.method === 'paymaya').length },
  ].filter(item => item.value > 0);

  // Invoice status distribution
  const invoiceStatusData = [
    { name: 'Paid', value: paidInvoices, color: '#22c55e' },
    { name: 'Unpaid', value: unpaidInvoices, color: '#eab308' },
    { name: 'Overdue', value: overdueInvoices, color: '#ef4444' }
  ].filter(item => item.value > 0);

  const COLORS = ['#22c55e', '#3b82f6', '#f97316', '#a855f7'];

  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      className="p-8"
    >
      <h2 className="text-xl mb-6 text-gray-800">Analytics & Reports</h2>

      {/* Key Metrics Cards */}
      <div className="grid grid-cols-4 gap-4 mb-8">
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.1 }}
          className="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg"
        >
          <div className="flex items-center justify-between mb-3">
            <Bed className="w-8 h-8 opacity-80" />
            <span className="text-3xl">{occupancyRate}%</span>
          </div>
          <div className="text-sm opacity-90">Occupancy Rate</div>
          <div className="text-xs opacity-75 mt-1">{occupiedBeds} / {totalBeds} beds occupied</div>
        </motion.div>

        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.2 }}
          className="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white shadow-lg"
        >
          <div className="flex items-center justify-between mb-3">
            <DollarSign className="w-8 h-8 opacity-80" />
            <span className="text-3xl">₱{totalRevenue}</span>
          </div>
          <div className="text-sm opacity-90">Total Revenue</div>
          <div className="text-xs opacity-75 mt-1">From {payments.length} payments</div>
        </motion.div>

        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.3 }}
          className="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg"
        >
          <div className="flex items-center justify-between mb-3">
            <Users className="w-8 h-8 opacity-80" />
            <span className="text-3xl">{activeBoarders}</span>
          </div>
          <div className="text-sm opacity-90">Active Boarders</div>
          <div className="text-xs opacity-75 mt-1">Out of {boarders.length} total</div>
        </motion.div>

        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.4 }}
          className="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-6 text-white shadow-lg"
        >
          <div className="flex items-center justify-between mb-3">
            <TrendingUp className="w-8 h-8 opacity-80" />
            <span className="text-3xl">{collectionRate}%</span>
          </div>
          <div className="text-sm opacity-90">Collection Rate</div>
          <div className="text-xs opacity-75 mt-1">{paidInvoices} / {invoices.length} paid</div>
        </motion.div>
      </div>

      {/* Charts Grid */}
      <div className="grid grid-cols-2 gap-6 mb-6">
        {/* Room Occupancy Chart */}
        <div className="bg-white rounded-xl p-6 shadow-md border border-gray-200">
          <h3 className="text-base mb-4 text-gray-800">Room Occupancy Distribution</h3>
          <ResponsiveContainer width="100%" height={300}>
            <BarChart data={roomOccupancyData}>
              <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
              <XAxis dataKey="name" tick={{ fontSize: 12 }} />
              <YAxis tick={{ fontSize: 12 }} />
              <Tooltip />
              <Legend />
              <Bar dataKey="occupied" stackId="a" fill="#22c55e" name="Occupied" />
              <Bar dataKey="available" stackId="a" fill="#e5e7eb" name="Available" />
            </BarChart>
          </ResponsiveContainer>
        </div>

        {/* Revenue Trend Chart */}
        <div className="bg-white rounded-xl p-6 shadow-md border border-gray-200">
          <h3 className="text-base mb-4 text-gray-800">Revenue Trend</h3>
          <ResponsiveContainer width="100%" height={300}>
            <LineChart data={revenueTrendData}>
              <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
              <XAxis dataKey="month" tick={{ fontSize: 12 }} />
              <YAxis tick={{ fontSize: 12 }} />
              <Tooltip />
              <Legend />
              <Line type="monotone" dataKey="amount" stroke="#22c55e" strokeWidth={3} name="Revenue (₱)" />
            </LineChart>
          </ResponsiveContainer>
        </div>

        {/* Payment Methods Chart */}
        <div className="bg-white rounded-xl p-6 shadow-md border border-gray-200">
          <h3 className="text-base mb-4 text-gray-800">Payment Methods Distribution</h3>
          <ResponsiveContainer width="100%" height={300}>
            <PieChart>
              <Pie
                data={paymentMethodsData}
                cx="50%"
                cy="50%"
                labelLine={false}
                label={({ name, percent }) => `${name}: ${(percent * 100).toFixed(0)}%`}
                outerRadius={100}
                fill="#8884d8"
                dataKey="value"
              >
                {paymentMethodsData.map((entry, index) => (
                  <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
                ))}
              </Pie>
              <Tooltip />
            </PieChart>
          </ResponsiveContainer>
        </div>

        {/* Invoice Status Chart */}
        <div className="bg-white rounded-xl p-6 shadow-md border border-gray-200">
          <h3 className="text-base mb-4 text-gray-800">Invoice Status Overview</h3>
          <ResponsiveContainer width="100%" height={300}>
            <PieChart>
              <Pie
                data={invoiceStatusData}
                cx="50%"
                cy="50%"
                labelLine={false}
                label={({ name, percent }) => `${name}: ${(percent * 100).toFixed(0)}%`}
                outerRadius={100}
                fill="#8884d8"
                dataKey="value"
              >
                {invoiceStatusData.map((entry, index) => (
                  <Cell key={`cell-${index}`} fill={entry.color} />
                ))}
              </Pie>
              <Tooltip />
            </PieChart>
          </ResponsiveContainer>
        </div>
      </div>

      {/* Financial Summary Table */}
      <div className="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div className="bg-gradient-to-r from-[#217346] to-[#1a5c37] px-6 py-4">
          <h3 className="text-base text-white">Financial Summary</h3>
        </div>
        <div className="p-6">
          <table className="w-full">
            <tbody>
              <tr className="border-b border-gray-200">
                <td className="py-3 text-sm text-gray-800">Total Expected Revenue (All Invoices)</td>
                <td className="py-3 text-sm text-right text-gray-800">₱{invoices.reduce((sum, i) => sum + i.amount, 0)}</td>
              </tr>
              <tr className="border-b border-gray-200">
                <td className="py-3 text-sm text-gray-800">Total Collected (Payments Received)</td>
                <td className="py-3 text-sm text-right text-green-600">₱{totalRevenue}</td>
              </tr>
              <tr className="border-b border-gray-200">
                <td className="py-3 text-sm text-gray-800">Pending Collections (Unpaid + Overdue)</td>
                <td className="py-3 text-sm text-right text-red-600">₱{pendingAmount}</td>
              </tr>
              <tr className="border-b border-gray-200">
                <td className="py-3 text-sm text-gray-800">Average Rent per Bed</td>
                <td className="py-3 text-sm text-right text-gray-800">₱{totalBeds > 0 ? Math.round(boarders.filter(b => b.status === 'active').reduce((sum, b) => sum + b.rentAmount, 0) / activeBoarders) : 0}</td>
              </tr>
              <tr className="border-b border-gray-200">
                <td className="py-3 text-sm text-gray-800">Monthly Revenue Potential (100% Occupancy)</td>
                <td className="py-3 text-sm text-right text-blue-600">₱{rooms.reduce((sum, r) => sum + (r.rentPerBed * r.totalBeds), 0)}</td>
              </tr>
              <tr className="bg-gradient-to-r from-gray-50 to-gray-100">
                <td className="py-3 text-sm text-gray-800">Current Monthly Revenue</td>
                <td className="py-3 text-sm text-right text-gray-800">₱{boarders.filter(b => b.status === 'active').reduce((sum, b) => sum + b.rentAmount, 0)}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      {/* Alerts Section */}
      {overdueInvoices > 0 && (
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          className="mt-6 bg-red-50 border border-red-200 rounded-xl p-6"
        >
          <div className="flex items-center gap-3">
            <AlertCircle className="w-6 h-6 text-red-600" />
            <div>
              <h3 className="text-base text-red-800">Action Required</h3>
              <p className="text-sm text-red-700 mt-1">
                You have {overdueInvoices} overdue invoice{overdueInvoices > 1 ? 's' : ''} worth ₱
                {invoices.filter(i => i.status === 'overdue').reduce((sum, i) => sum + i.amount, 0)} that need attention.
              </p>
            </div>
          </div>
        </motion.div>
      )}
    </motion.div>
  );
}

