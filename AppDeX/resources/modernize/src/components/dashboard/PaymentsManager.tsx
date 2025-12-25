import { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { Plus, Edit, Trash2, ChevronDown, ChevronUp, Eye, Receipt } from 'lucide-react';
import { Button } from '../ui/button';
import { Input } from '../ui/input';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '../ui/dialog';
import { useData, Payment, AdvancedPayment } from '../../context/DataContext';

interface CombinedPayment {
  id: string;
  type: 'standard' | 'advanced';
  receiptNumber: string;
  date: string;
  payer: string; // Boarder or Tenant name
  reference: string; // Invoice # or Advanced details
  amount: number;
  method: string;
  notes: string;
  raw: Payment | AdvancedPayment;
}

export default function PaymentsManager() {
  const { payments, advancedPayments, invoices, boarders, addPayment, updatePayment, deletePayment, addAdvancedPayment, searchQuery } = useData();
  const [sortField, setSortField] = useState<keyof CombinedPayment>('date');
  const [sortDirection, setSortDirection] = useState<'asc' | 'desc'>('desc');
  
  // State
  const [showRecordPayment, setShowRecordPayment] = useState(false);
  const [showEditPayment, setShowEditPayment] = useState(false);
  const [showPaymentDetails, setShowPaymentDetails] = useState(false);
  const [selectedPayment, setSelectedPayment] = useState<CombinedPayment | null>(null);
  const [filterMethod, setFilterMethod] = useState<'all' | 'cash' | 'bank-transfer' | 'gcash' | 'paymaya'>('all');
  
  // Form State
  const [paymentType, setPaymentType] = useState<'standard' | 'advanced'>('standard');
  const [newPayment, setNewPayment] = useState({
    invoiceId: '',
    tenantId: '',
    paymentDate: new Date().toISOString().split('T')[0],
    amount: '',
    method: 'cash' as 'cash' | 'bank-transfer' | 'gcash' | 'paymaya',
    notes: ''
  });

  const [editPaymentForm, setEditPaymentForm] = useState({
    id: '',
    type: 'standard' as 'standard' | 'advanced',
    amount: '',
    paymentDate: '',
    method: 'cash' as 'cash' | 'bank-transfer' | 'gcash' | 'paymaya',
    notes: ''
  });

  // Combine and Normalize Data
  const allPayments: CombinedPayment[] = [
    ...payments.map(p => ({
      id: p.id,
      type: 'standard' as const,
      receiptNumber: p.receiptNumber,
      date: p.paymentDate,
      payer: p.boarderName,
      reference: p.invoiceNumber,
      amount: p.amount,
      method: p.method,
      notes: p.notes,
      raw: p
    })),
    ...advancedPayments.map(p => ({
      id: p.id,
      type: 'advanced' as const,
      receiptNumber: p.receiptNumber,
      date: p.paymentDate,
      payer: p.tenantName,
      reference: `Credit (Bal: ₱${p.remainingAmount})`,
      amount: p.amount,
      method: p.method,
      notes: p.notes,
      raw: p
    }))
  ];

  const handleSort = (field: keyof CombinedPayment) => {
    if (sortField === field) {
      setSortDirection(sortDirection === 'asc' ? 'desc' : 'asc');
    } else {
      setSortField(field);
      setSortDirection('asc');
    }
  };

  const filteredPayments = allPayments.filter(payment => {
    const matchesSearch = searchQuery === '' ||
      payment.receiptNumber.toLowerCase().includes(searchQuery.toLowerCase()) ||
      payment.payer.toLowerCase().includes(searchQuery.toLowerCase()) ||
      payment.reference.toLowerCase().includes(searchQuery.toLowerCase());
    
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

  const handleRecordPayment = () => {
    if (paymentType === 'standard') {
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
      }
    } else {
      if (newPayment.tenantId && newPayment.amount) {
        addAdvancedPayment({
          tenantId: newPayment.tenantId,
          amount: parseFloat(newPayment.amount),
          paymentDate: newPayment.paymentDate,
          method: newPayment.method,
          notes: newPayment.notes,
          status: 'completed'
        });
      }
    }
    setShowRecordPayment(false);
    resetForm();
  };

  const resetForm = (type?: 'standard' | 'advanced') => {
    setNewPayment({ 
      invoiceId: '', 
      tenantId: '',
      paymentDate: new Date().toISOString().split('T')[0], 
      amount: '', 
      method: 'cash',
      notes: ''
    });
    if (type) {
      setPaymentType(type);
    }
  };

  const handleUpdatePayment = async () => {
    // Only standard payments update is fully implemented in this context for now
    if (editPaymentForm.id && editPaymentForm.type === 'standard') {
      await updatePayment(editPaymentForm.id, {
        amount: parseFloat(editPaymentForm.amount),
        paymentDate: editPaymentForm.paymentDate,
        method: editPaymentForm.method,
        notes: editPaymentForm.notes
      });
      setShowEditPayment(false);
    } else {
      alert("Editing advanced payments is not yet supported.");
      setShowEditPayment(false);
    }
  };

  const openEditDialog = (payment: CombinedPayment) => {
    setEditPaymentForm({
      id: payment.id,
      type: payment.type,
      amount: payment.amount.toString(),
      paymentDate: payment.date.split('T')[0],
      method: payment.method as any,
      notes: payment.notes
    });
    setShowEditPayment(true);
  };

  const handleDeletePayment = async (payment: CombinedPayment) => {
    if (confirm('Are you sure you want to delete this payment record?')) {
      if (payment.type === 'standard') {
        await deletePayment(payment.id);
      } else {
        // Since deleteAdvancedPayment isn't in context, we call the service directly or add it to context.
        // For simplicity here, assuming we added it to context or just handle it.
        // Actually, let's just use the service directly for now if not in context, 
        // BUT better to add to context to keep state in sync.
        // Wait, 'deleteAdvancedPayment' IS NOT in DataContextType yet. 
        // Let's implement it in dataService and component properly.
        // For now, I'll update this block to assume we will add it to DataContext.
        try {
            await dataService.deleteAdvancedPayment(payment.id);
            // Manually refresh state since it's not in context yet
            const updated = advancedPayments.filter(p => p.id !== payment.id);
            // We can't update global state easily without the context setter.
            // Let's reload the page or fetch data again? 
            // Better: use the window.location.reload() as a fallback or add to context.
            // I will ADD it to context in the next steps.
            window.location.reload(); 
        } catch (error) {
            console.error(error);
            alert("Failed to delete advanced payment");
        }
      }
    }
  };

  const getMethodBadge = (method: string) => {
    const colors = {
      'cash': 'bg-green-100 text-green-700',
      'bank-transfer': 'bg-blue-100 text-blue-700',
      'gcash': 'bg-orange-100 text-orange-700',
      'paymaya': 'bg-purple-100 text-purple-700',
      'advanced_payment': 'bg-yellow-100 text-yellow-700'
    };
    return colors[method as keyof typeof colors] || 'bg-gray-100 text-gray-700';
  };

  const getMethodLabel = (method: string) => {
    const labels = {
      'cash': 'Cash',
      'bank-transfer': 'Bank Transfer',
      'gcash': 'GCash',
      'paymaya': 'PayMaya',
      'advanced_payment': 'Credit Applied'
    };
    return labels[method as keyof typeof labels] || method;
  };

  const SortIcon = ({ field }: { field: keyof CombinedPayment }) => {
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
        <h2 className="text-xl text-gray-800">Payments History</h2>
        <div className="flex gap-3">
          <div className="flex gap-1 bg-gray-100 p-1 rounded-lg">
            <button onClick={() => setFilterMethod('all')} className={`px-3 py-1 text-sm rounded ${filterMethod === 'all' ? 'bg-white shadow-sm' : ''}`}>All</button>
            <button onClick={() => setFilterMethod('cash')} className={`px-3 py-1 text-sm rounded ${filterMethod === 'cash' ? 'bg-white shadow-sm' : ''}`}>Cash</button>
            <button onClick={() => setFilterMethod('bank-transfer')} className={`px-3 py-1 text-sm rounded ${filterMethod === 'bank-transfer' ? 'bg-white shadow-sm' : ''}`}>Bank</button>
            <button onClick={() => setFilterMethod('gcash')} className={`px-3 py-1 text-sm rounded ${filterMethod === 'gcash' ? 'bg-white shadow-sm' : ''}`}>GCash</button>
            <button onClick={() => setFilterMethod('paymaya')} className={`px-3 py-1 text-sm rounded ${filterMethod === 'paymaya' ? 'bg-white shadow-sm' : ''}`}>PayMaya</button>
          </div>
          <Button
            onClick={() => setShowRecordPayment(true)}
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
                <button onClick={() => handleSort('date')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Date <SortIcon field="date" />
                </button>
              </th>
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('payer')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Payer <SortIcon field="payer" />
                </button>
              </th>
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('reference')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Reference <SortIcon field="reference" />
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
              <th className="px-6 py-4 text-center text-sm text-white">Actions</th>
            </tr>
          </thead>
          <tbody>
            <AnimatePresence>
              {sortedPayments.map((payment, index) => (
                <motion.tr
                  key={`${payment.type}-${payment.id}`}
                  initial={{ opacity: 0, x: -20 }}
                  animate={{ opacity: 1, x: 0 }}
                  exit={{ opacity: 0, x: 20 }}
                  transition={{ delay: index * 0.03 }}
                  className={`${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'} hover:bg-blue-50 transition-colors`}
                >
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100 flex items-center gap-2">
                    {payment.type === 'advanced' && <span className="w-2 h-2 rounded-full bg-yellow-400" title="Advanced Payment"></span>}
                    {payment.receiptNumber}
                  </td>
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{new Date(payment.date).toLocaleDateString()}</td>
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{payment.payer}</td>
                  <td className="px-6 py-3 text-sm text-blue-600 border-r border-gray-100">{payment.reference}</td>
                  <td className="px-6 py-3 text-sm text-right text-gray-800 border-r border-gray-100">₱{payment.amount}</td>
                  <td className="px-6 py-3 text-center border-r border-gray-100">
                    <span className={`inline-block px-3 py-1 text-xs rounded-lg ${getMethodBadge(payment.method)}`}>
                      {getMethodLabel(payment.method)}
                    </span>
                  </td>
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
                        className="h-8 w-8 p-0 hover:bg-blue-100 rounded-lg"
                        onClick={() => openEditDialog(payment)}
                      >
                        <Edit className="w-4 h-4 text-gray-600" />
                      </Button>
                      <Button
                        variant="ghost"
                        size="sm"
                        className="h-8 w-8 p-0 text-red-600 hover:bg-red-50 rounded-lg"
                        onClick={() => handleDeletePayment(payment)}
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
                TOTAL TRANSACTIONS: {sortedPayments.length}
              </td>
              <td className="px-6 py-3 text-sm text-right text-gray-800 border-r border-gray-200">
                ₱{sortedPayments.reduce((sum, p) => sum + (typeof p.amount === 'number' ? p.amount : 0), 0).toLocaleString()}
              </td>
              <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-200" colSpan={2}>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      {/* Combined Record Payment Dialog */}
      <Dialog open={showRecordPayment} onOpenChange={(open) => {
        setShowRecordPayment(open);
        if (!open) resetForm();
      }}>
        <DialogContent className="bg-white rounded-2xl">
          <DialogHeader>
            <DialogTitle className="text-xl">Record Payment</DialogTitle>
          </DialogHeader>
          
          <div className="space-y-4">
            {/* Payment Type Toggle */}
            <div className="flex p-1 bg-gray-100 rounded-lg">
              <button
                onClick={() => resetForm('standard')}
                className={`flex-1 py-2 text-sm font-medium rounded-md transition-all ${
                  paymentType === 'standard' ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700'
                }`}
              >
                Pay Invoice
              </button>
              <button
                onClick={() => resetForm('advanced')}
                className={`flex-1 py-2 text-sm font-medium rounded-md transition-all ${
                  paymentType === 'advanced' ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700'
                }`}
              >
                Advanced Payment
              </button>
            </div>

            {paymentType === 'standard' ? (
              // Standard Payment Form
              <>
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
              </>
            ) : (
              // Advanced Payment Form
              <>
                <div>
                  <label className="block text-sm mb-2 text-gray-700">Select Tenant</label>
                  <select
                    value={newPayment.tenantId}
                    onChange={(e) => {
                       // Reset amount when tenant changes
                       setNewPayment({ ...newPayment, tenantId: e.target.value, amount: '' });
                    }}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#2b579a]/20"
                  >
                    <option value="">Select a tenant...</option>
                    {boarders.filter(b => b.status === 'active').map(boarder => (
                      <option key={boarder.id} value={boarder.id}>
                        {boarder.name} (Room {boarder.room}) - Rent: ₱{boarder.rentAmount}
                      </option>
                    ))}
                  </select>
                  
                  {newPayment.tenantId && (() => {
                      const tenant = boarders.find(b => b.id === newPayment.tenantId);
                      if (tenant && tenant.rentAmount > 0) {
                          return (
                              <div className="mt-2 flex flex-wrap gap-2">
                                  <span className="text-xs text-gray-500 w-full mb-1">Quick Add:</span>
                                  {[1, 2, 3, 6, 12].map(months => (
                                      <button
                                          key={months}
                                          type="button"
                                          onClick={() => setNewPayment({
                                              ...newPayment,
                                              amount: (tenant.rentAmount * months).toString()
                                          })}
                                          className="px-2 py-1 text-xs bg-blue-50 text-blue-700 rounded hover:bg-blue-100 border border-blue-200 transition"
                                      >
                                          {months} Mo ({months * tenant.rentAmount})
                                      </button>
                                  ))}
                              </div>
                          );
                      }
                      return null;
                  })()}
                </div>
              </>
            )}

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
                  placeholder={paymentType === 'standard' ? "150" : "5000"}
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
                onClick={handleRecordPayment}
                disabled={
                  (paymentType === 'standard' && !newPayment.invoiceId) || 
                  (paymentType === 'advanced' && !newPayment.tenantId) || 
                  !newPayment.amount
                }
                className="flex-1 bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 rounded-lg disabled:opacity-50"
              >
                {paymentType === 'standard' ? 'Pay Invoice' : 'Record Advance'}
              </Button>
              <Button
                variant="outline"
                onClick={() => setShowRecordPayment(false)}
                className="flex-1 rounded-lg"
              >
                Cancel
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>

      {/* Edit Payment Dialog */}
      <Dialog open={showEditPayment} onOpenChange={setShowEditPayment}>
        <DialogContent className="bg-white rounded-2xl">
          <DialogHeader>
            <DialogTitle className="text-xl">Edit Payment</DialogTitle>
          </DialogHeader>
          <div className="space-y-4">
            {/* Note: Editing type is not supported */}
            <div className="grid grid-cols-2 gap-4">
              <div>
                <label className="block text-sm mb-2 text-gray-700">Payment Date</label>
                <Input
                  type="date"
                  value={editPaymentForm.paymentDate}
                  onChange={(e) => setEditPaymentForm({ ...editPaymentForm, paymentDate: e.target.value })}
                  className="rounded-lg"
                />
              </div>
              <div>
                <label className="block text-sm mb-2 text-gray-700">Amount (₱)</label>
                <Input
                  type="number"
                  value={editPaymentForm.amount}
                  onChange={(e) => setEditPaymentForm({ ...editPaymentForm, amount: e.target.value })}
                  className="rounded-lg"
                />
              </div>
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Payment Method</label>
              <select
                value={editPaymentForm.method}
                onChange={(e) => setEditPaymentForm({ ...editPaymentForm, method: e.target.value as any })}
                className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#2b579a]/20"
              >
                <option value="cash">Cash</option>
                <option value="bank-transfer">Bank Transfer</option>
                <option value="gcash">GCash</option>
                <option value="paymaya">PayMaya</option>
              </select>
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Notes</label>
              <Input
                type="text"
                value={editPaymentForm.notes}
                onChange={(e) => setEditPaymentForm({ ...editPaymentForm, notes: e.target.value })}
                className="rounded-lg"
              />
            </div>
            <div className="flex gap-3 pt-4">
              <Button
                onClick={handleUpdatePayment}
                className="flex-1 bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 rounded-lg"
              >
                Update Payment
              </Button>
              <Button
                variant="outline"
                onClick={() => setShowEditPayment(false)}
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
                  <div className="text-gray-800">{new Date(selectedPayment.date).toLocaleDateString()}</div>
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
                  <div className="text-sm text-gray-600">Payer</div>
                  <div className="text-gray-800">{selectedPayment.payer}</div>
                </div>
                <div className="p-4 bg-purple-50 rounded-xl">
                  <div className="text-sm text-gray-600">Reference</div>
                  <div className="text-gray-800">{selectedPayment.reference}</div>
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
                    <div className="text-sm text-gray-600">Payment Type</div>
                    <div className="text-lg text-green-700 capitalize">{selectedPayment.type} Payment</div>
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