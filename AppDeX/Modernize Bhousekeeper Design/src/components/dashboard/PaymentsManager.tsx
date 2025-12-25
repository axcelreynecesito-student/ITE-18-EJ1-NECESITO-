import { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { Plus, Edit, Trash2, ChevronDown, ChevronUp, Eye, Receipt } from 'lucide-react';
import { Button } from '../ui/button';
import { Input } from '../ui/input';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '../ui/dialog';
import { useData } from '../Dashboard';

interface Payment {
  id: string;
  receiptNumber: string;
  paymentDate: string;
  boarderName: string;
  invoiceNumber: string;
  invoiceId: string;
  amount: number;
  method: 'cash' | 'bank-transfer' | 'gcash' | 'paymaya';
  notes: string;
}

export default function PaymentsManager() {
  const { payments, invoices, addPayment, deletePayment, searchQuery } = useData();
  const [sortField, setSortField] = useState<keyof Payment>('paymentDate');
  const [sortDirection, setSortDirection] = useState<'asc' | 'desc'>('desc');
  const [showAddPayment, setShowAddPayment] = useState(false);
  const [showPaymentDetails, setShowPaymentDetails] = useState(false);
  const [selectedPayment, setSelectedPayment] = useState<Payment | null>(null);
  const [filterMethod, setFilterMethod] = useState<'all' | 'cash' | 'bank-transfer' | 'gcash' | 'paymaya'>('all');
  const [newPayment, setNewPayment] = useState({
    invoiceId: '',
    paymentDate: new Date().toISOString().split('T')[0],
    amount: '',
    method: 'cash' as 'cash' | 'bank-transfer' | 'gcash' | 'paymaya',
    notes: ''
  });

  const handleSort = (field: keyof Payment) => {
    if (sortField === field) {
      setSortDirection(sortDirection === 'asc' ? 'desc' : 'asc');
    } else {
      setSortField(field);
      setSortDirection('asc');
    }
  };

  const filteredPayments = payments.filter(payment => {
    const matchesSearch = searchQuery === '' ||
      payment.receiptNumber.toLowerCase().includes(searchQuery.toLowerCase()) ||
      payment.boarderName.toLowerCase().includes(searchQuery.toLowerCase()) ||
      payment.invoiceNumber.toLowerCase().includes(searchQuery.toLowerCase());
    
    const matchesFilter = filterMethod === 'all' || payment.method === filterMethod;
    
    return matchesSearch && matchesFilter;
  });

  const sortedPayments = [...filteredPayments].sort((a, b) => {
    const aVal = a[sortField];
    const bVal = b[sortField];
    const modifier = sortDirection === 'asc' ? 1 : -1;
    
    if (typeof aVal === 'string' && typeof bVal === 'string') {
      return aVal.localeCompare(bVal) * modifier;
    }
    return ((aVal as number) - (bVal as number)) * modifier;
  });

  const handleAddPayment = () => {
    const invoice = invoices.find(inv => inv.id === newPayment.invoiceId);
    if (invoice) {
      addPayment({
        paymentDate: newPayment.paymentDate,
        boarderName: invoice.boarderName,
        invoiceNumber: invoice.invoiceNumber,
        invoiceId: invoice.id,
        amount: parseFloat(newPayment.amount),
        method: newPayment.method,
        notes: newPayment.notes
      });
      setShowAddPayment(false);
      setNewPayment({ 
        invoiceId: '', 
        paymentDate: new Date().toISOString().split('T')[0], 
        amount: '', 
        method: 'cash',
        notes: ''
      });
    }
  };

  const handleDeletePayment = (id: string) => {
    if (confirm('Are you sure you want to delete this payment record?')) {
      deletePayment(id);
    }
  };

  const getMethodBadge = (method: string) => {
    const colors = {
      'cash': 'bg-green-100 text-green-700',
      'bank-transfer': 'bg-blue-100 text-blue-700',
      'gcash': 'bg-orange-100 text-orange-700',
      'paymaya': 'bg-purple-100 text-purple-700'
    };
    return colors[method as keyof typeof colors] || 'bg-gray-100 text-gray-700';
  };

  const getMethodLabel = (method: string) => {
    const labels = {
      'cash': 'Cash',
      'bank-transfer': 'Bank Transfer',
      'gcash': 'GCash',
      'paymaya': 'PayMaya'
    };
    return labels[method as keyof typeof labels] || method;
  };

  const SortIcon = ({ field }: { field: keyof Payment }) => {
    if (sortField !== field) return <ChevronDown className="w-4 h-4 text-white/60" />;
    return sortDirection === 'asc' ? 
      <ChevronUp className="w-4 h-4 text-white" /> : 
      <ChevronDown className="w-4 h-4 text-white" />;
  };

  const unpaidInvoices = invoices.filter(inv => inv.status !== 'paid');

  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      className="p-8"
    >
      <div className="flex items-center justify-between mb-6">
        <h2 className="text-xl text-gray-800">Payments Record</h2>
        <div className="flex gap-3">
          <div className="flex gap-1 bg-gray-100 p-1 rounded-lg">
            <button
              onClick={() => setFilterMethod('all')}
              className={`px-3 py-1 text-sm rounded ${filterMethod === 'all' ? 'bg-white shadow-sm' : ''}`}
            >
              All
            </button>
            <button
              onClick={() => setFilterMethod('cash')}
              className={`px-3 py-1 text-sm rounded ${filterMethod === 'cash' ? 'bg-white shadow-sm' : ''}`}
            >
              Cash
            </button>
            <button
              onClick={() => setFilterMethod('bank-transfer')}
              className={`px-3 py-1 text-sm rounded ${filterMethod === 'bank-transfer' ? 'bg-white shadow-sm' : ''}`}
            >
              Bank
            </button>
            <button
              onClick={() => setFilterMethod('gcash')}
              className={`px-3 py-1 text-sm rounded ${filterMethod === 'gcash' ? 'bg-white shadow-sm' : ''}`}
            >
              GCash
            </button>
            <button
              onClick={() => setFilterMethod('paymaya')}
              className={`px-3 py-1 text-sm rounded ${filterMethod === 'paymaya' ? 'bg-white shadow-sm' : ''}`}
            >
              PayMaya
            </button>
          </div>
          <Button
            onClick={() => setShowAddPayment(true)}
            size="sm"
            className="bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 text-white gap-2 rounded-lg shadow-md hover:shadow-lg transition-all"
          >
            <Plus className="w-4 h-4" />
            Record Payment
          </Button>
        </div>
      </div>

      {/* Modern Excel-style Table */}
      <div className="overflow-hidden rounded-xl border border-gray-200 shadow-sm">
        <table className="w-full">
          <thead>
            <tr className="bg-gradient-to-r from-[#217346] to-[#1a5c37]">
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('receiptNumber')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Receipt # <SortIcon field="receiptNumber" />
                </button>
              </th>
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('paymentDate')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Payment Date <SortIcon field="paymentDate" />
                </button>
              </th>
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('boarderName')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Boarder <SortIcon field="boarderName" />
                </button>
              </th>
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('invoiceNumber')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Invoice # <SortIcon field="invoiceNumber" />
                </button>
              </th>
              <th className="px-6 py-4 text-right text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('amount')} className="flex items-center gap-2 hover:opacity-80 transition-opacity ml-auto">
                  Amount <SortIcon field="amount" />
                </button>
              </th>
              <th className="px-6 py-4 text-center text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('method')} className="flex items-center gap-2 hover:opacity-80 transition-opacity mx-auto">
                  Method <SortIcon field="method" />
                </button>
              </th>
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">Notes</th>
              <th className="px-6 py-4 text-center text-sm text-white">Actions</th>
            </tr>
          </thead>
          <tbody>
            <AnimatePresence>
              {sortedPayments.map((payment, index) => (
                <motion.tr
                  key={payment.id}
                  initial={{ opacity: 0, x: -20 }}
                  animate={{ opacity: 1, x: 0 }}
                  exit={{ opacity: 0, x: 20 }}
                  transition={{ delay: index * 0.03 }}
                  className={`${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'} hover:bg-blue-50 transition-colors`}
                >
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{payment.receiptNumber}</td>
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{new Date(payment.paymentDate).toLocaleDateString()}</td>
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{payment.boarderName}</td>
                  <td className="px-6 py-3 text-sm text-blue-600 border-r border-gray-100">{payment.invoiceNumber}</td>
                  <td className="px-6 py-3 text-sm text-right text-gray-800 border-r border-gray-100">₱{payment.amount}</td>
                  <td className="px-6 py-3 text-center border-r border-gray-100">
                    <span className={`inline-block px-3 py-1 text-xs rounded-lg ${getMethodBadge(payment.method)}`}>
                      {getMethodLabel(payment.method)}
                    </span>
                  </td>
                  <td className="px-6 py-3 text-sm text-gray-600 border-r border-gray-100">{payment.notes || '-'}</td>
                  <td className="px-6 py-3 text-center">
                    <div className="flex items-center justify-center gap-1">
                      <Button 
                        variant="ghost" 
                        size="sm" 
                        className="h-8 w-8 p-0 hover:bg-purple-100 rounded-lg"
                        onClick={() => {
                          setSelectedPayment(payment);
                          setShowPaymentDetails(true);
                        }}
                      >
                        <Eye className="w-4 h-4 text-purple-600" />
                      </Button>
                      <Button
                        variant="ghost"
                        size="sm"
                        className="h-8 w-8 p-0 text-red-600 hover:bg-red-50 rounded-lg"
                        onClick={() => handleDeletePayment(payment.id)}
                      >
                        <Trash2 className="w-4 h-4" />
                      </Button>
                    </div>
                  </td>
                </motion.tr>
              ))}
            </AnimatePresence>
            {/* Summary Row */}
            <tr className="bg-gradient-to-r from-gray-100 to-gray-50 font-medium">
              <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-200" colSpan={4}>
                TOTAL PAYMENTS: {payments.length}
              </td>
              <td className="px-6 py-3 text-sm text-right text-gray-800 border-r border-gray-200">
                ₱{payments.reduce((sum, p) => sum + p.amount, 0)}
              </td>
              <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-200" colSpan={3}>
                AVG: ₱{payments.length > 0 ? Math.round(payments.reduce((sum, p) => sum + p.amount, 0) / payments.length) : 0}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      {/* Add Payment Dialog */}
      <Dialog open={showAddPayment} onOpenChange={setShowAddPayment}>
        <DialogContent className="bg-white rounded-2xl">
          <DialogHeader>
            <DialogTitle className="text-xl">Record New Payment</DialogTitle>
          </DialogHeader>
          <div className="space-y-4">
            <div>
              <label className="block text-sm mb-2 text-gray-700">Select Invoice</label>
              <select
                value={newPayment.invoiceId}
                onChange={(e) => {
                  const invoice = invoices.find(inv => inv.id === e.target.value);
                  setNewPayment({ 
                    ...newPayment, 
                    invoiceId: e.target.value,
                    amount: invoice ? invoice.amount.toString() : ''
                  });
                }}
                className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#2b579a]/20"
              >
                <option value="">Select an invoice...</option>
                {unpaidInvoices.map(invoice => (
                  <option key={invoice.id} value={invoice.id}>
                    {invoice.invoiceNumber} - {invoice.boarderName} (₱{invoice.amount})
                  </option>
                ))}
              </select>
              {unpaidInvoices.length === 0 && (
                <p className="text-sm text-gray-500 mt-1">No unpaid invoices available</p>
              )}
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div>
                <label className="block text-sm mb-2 text-gray-700">Payment Date</label>
                <Input
                  type="date"
                  value={newPayment.paymentDate}
                  onChange={(e) => setNewPayment({ ...newPayment, paymentDate: e.target.value })}
                  className="rounded-lg"
                />
              </div>
              <div>
                <label className="block text-sm mb-2 text-gray-700">Amount (₱)</label>
                <Input
                  type="number"
                  value={newPayment.amount}
                  onChange={(e) => setNewPayment({ ...newPayment, amount: e.target.value })}
                  className="rounded-lg"
                  placeholder="150"
                />
              </div>
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Payment Method</label>
              <select
                value={newPayment.method}
                onChange={(e) => setNewPayment({ ...newPayment, method: e.target.value as any })}
                className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#2b579a]/20"
              >
                <option value="cash">Cash</option>
                <option value="bank-transfer">Bank Transfer</option>
                <option value="gcash">GCash</option>
                <option value="paymaya">PayMaya</option>
              </select>
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Notes (Optional)</label>
              <Input
                type="text"
                value={newPayment.notes}
                onChange={(e) => setNewPayment({ ...newPayment, notes: e.target.value })}
                className="rounded-lg"
                placeholder="Additional notes..."
              />
            </div>
            <div className="flex gap-3 pt-4">
              <Button
                onClick={handleAddPayment}
                disabled={!newPayment.invoiceId || !newPayment.amount}
                className="flex-1 bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 rounded-lg disabled:opacity-50"
              >
                Record Payment
              </Button>
              <Button
                variant="outline"
                onClick={() => setShowAddPayment(false)}
                className="flex-1 rounded-lg"
              >
                Cancel
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>

      {/* Payment Details Dialog */}
      <Dialog open={showPaymentDetails} onOpenChange={setShowPaymentDetails}>
        <DialogContent className="bg-white rounded-2xl max-w-2xl">
          <DialogHeader>
            <DialogTitle className="text-xl flex items-center gap-2">
              <Receipt className="w-5 h-5" />
              Payment Receipt - {selectedPayment?.receiptNumber}
            </DialogTitle>
          </DialogHeader>
          {selectedPayment && (
            <div className="space-y-4">
              <div className="grid grid-cols-2 gap-4">
                <div className="p-4 bg-blue-50 rounded-xl">
                  <div className="text-sm text-gray-600">Payment Date</div>
                  <div className="text-gray-800">{new Date(selectedPayment.paymentDate).toLocaleDateString()}</div>
                </div>
                <div className="p-4 bg-blue-50 rounded-xl">
                  <div className="text-sm text-gray-600">Receipt Number</div>
                  <div className="text-gray-800">{selectedPayment.receiptNumber}</div>
                </div>
                <div className="p-4 bg-green-50 rounded-xl">
                  <div className="text-sm text-gray-600">Amount Paid</div>
                  <div className="text-2xl text-gray-800">₱{selectedPayment.amount}</div>
                </div>
                <div className="p-4 bg-green-50 rounded-xl">
                  <div className="text-sm text-gray-600">Payment Method</div>
                  <span className={`inline-block px-3 py-1 text-sm rounded-lg ${getMethodBadge(selectedPayment.method)}`}>
                    {getMethodLabel(selectedPayment.method)}
                  </span>
                </div>
                <div className="p-4 bg-purple-50 rounded-xl">
                  <div className="text-sm text-gray-600">Boarder</div>
                  <div className="text-gray-800">{selectedPayment.boarderName}</div>
                </div>
                <div className="p-4 bg-purple-50 rounded-xl">
                  <div className="text-sm text-gray-600">Invoice Reference</div>
                  <div className="text-gray-800">{selectedPayment.invoiceNumber}</div>
                </div>
              </div>

              {selectedPayment.notes && (
                <div className="p-4 bg-gray-50 rounded-xl">
                  <div className="text-sm text-gray-600 mb-1">Notes</div>
                  <div className="text-gray-800">{selectedPayment.notes}</div>
                </div>
              )}

              <div className="p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200">
                <div className="flex items-center justify-between">
                  <div>
                    <div className="text-sm text-gray-600">Payment Status</div>
                    <div className="text-lg text-green-700">Payment Received ✓</div>
                  </div>
                  <div className="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                    <Receipt className="w-8 h-8 text-green-600" />
                  </div>
                </div>
              </div>
            </div>
          )}
        </DialogContent>
      </Dialog>
    </motion.div>
  );
}
