import { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { Plus, Edit, Trash2, ChevronDown, ChevronUp, Eye, FileText } from 'lucide-react';
import { Button } from '../ui/button';
import { Input } from '../ui/input';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '../ui/dialog';
import { useData } from '../../context/DataContext';

interface Invoice {
  id: string;
  invoiceNumber: string;
  boarderName: string;
  boarderId: string;
  room: string;
  amount: number;
  dueDate: string;
  issueDate: string;
  status: 'paid' | 'unpaid' | 'overdue';
}

export default function InvoicesManager() {
  const { invoices, boarders, addInvoice, updateInvoice, deleteInvoice, searchQuery, payments } = useData();
  const [sortField, setSortField] = useState<keyof Invoice>('dueDate');
  const [sortDirection, setSortDirection] = useState<'asc' | 'desc'>('desc');
  const [showAddInvoice, setShowAddInvoice] = useState(false);
  const [showEditInvoice, setShowEditInvoice] = useState(false);
  const [showInvoiceDetails, setShowInvoiceDetails] = useState(false);
  const [selectedInvoice, setSelectedInvoice] = useState<Invoice | null>(null);
  const [filterStatus, setFilterStatus] = useState<'all' | 'paid' | 'unpaid' | 'overdue'>('all');
  const [newInvoice, setNewInvoice] = useState({
    boarderId: '',
    amount: '',
    dueDate: '',
    issueDate: new Date().toISOString().split('T')[0]
  });
  // State for editing
  const [editForm, setEditForm] = useState({
    id: '',
    amount: '',
    dueDate: '',
    status: 'unpaid'
  });

  const handleSort = (field: keyof Invoice) => {
    if (sortField === field) {
      setSortDirection(sortDirection === 'asc' ? 'desc' : 'asc');
    } else {
      setSortField(field);
      setSortDirection('asc');
    }
  };

  const filteredInvoices = invoices.filter(invoice => {
    const matchesSearch = searchQuery === '' ||
      invoice.invoiceNumber.toLowerCase().includes(searchQuery.toLowerCase()) ||
      invoice.boarderName.toLowerCase().includes(searchQuery.toLowerCase()) ||
      invoice.room.includes(searchQuery);
    
    const matchesFilter = filterStatus === 'all' || invoice.status === filterStatus;
    
    return matchesSearch && matchesFilter;
  });

  const sortedInvoices = [...filteredInvoices].sort((a, b) => {
    const aVal = a[sortField];
    const bVal = b[sortField];
    const modifier = sortDirection === 'asc' ? 1 : -1;
    
    if (typeof aVal === 'string' && typeof bVal === 'string') {
      return aVal.localeCompare(bVal) * modifier;
    }
    return ((aVal as number) - (bVal as number)) * modifier;
  });

  const handleAddInvoice = () => {
    const boarder = boarders.find(b => b.id === newInvoice.boarderId);
    if (boarder) {
      // Check if due date is overdue
      const dueDate = new Date(newInvoice.dueDate);
      const today = new Date();
      const status = dueDate < today ? 'overdue' : 'unpaid';

      addInvoice({
        boarderName: boarder.name,
        boarderId: boarder.id,
        room: boarder.room,
        amount: parseFloat(newInvoice.amount),
        dueDate: newInvoice.dueDate,
        issueDate: newInvoice.issueDate,
        status: status
      });
      setShowAddInvoice(false);
      setNewInvoice({ boarderId: '', amount: '', dueDate: '', issueDate: new Date().toISOString().split('T')[0] });
    }
  };

  const handleUpdateInvoice = () => {
    if (editForm.id) {
      updateInvoice(editForm.id, {
        amount: parseFloat(editForm.amount),
        dueDate: editForm.dueDate,
        status: editForm.status as 'paid' | 'unpaid' | 'overdue'
      });
      setShowEditInvoice(false);
    }
  };

  const openEditDialog = (invoice: Invoice) => {
    setEditForm({
      id: invoice.id,
      amount: invoice.amount.toString(),
      dueDate: invoice.dueDate,
      status: invoice.status
    });
    setShowEditInvoice(true);
  };

  const handleDeleteInvoice = (id: string) => {
    if (confirm('Are you sure you want to delete this invoice?')) {
      deleteInvoice(id);
    }
  };

  const markAsPaid = (id: string) => {
    updateInvoice(id, { status: 'paid' });
  };

  const markAsUnpaid = (id: string) => {
    updateInvoice(id, { status: 'unpaid' });
  };

  const getInvoicePayments = (invoiceId: string) => {
    return payments.filter(p => p.invoiceId === invoiceId);
  };

  const getStatusColor = (status: string) => {
    if (status === 'paid') return 'bg-green-100 text-green-700';
    if (status === 'overdue') return 'bg-red-100 text-red-700';
    return 'bg-yellow-100 text-yellow-700';
  };

  const SortIcon = ({ field }: { field: keyof Invoice }) => {
    if (sortField !== field) return <ChevronDown className="w-4 h-4 text-white/60" />;
    return sortDirection === 'asc' ? 
      <ChevronUp className="w-4 h-4 text-white" /> : 
      <ChevronDown className="w-4 h-4 text-white" />;
  };

  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      className="p-8"
    >
      <div className="flex items-center justify-between mb-6">
        <h2 className="text-xl text-gray-800">Invoices Management</h2>
        <div className="flex gap-3">
          <div className="flex gap-1 bg-gray-100 p-1 rounded-lg">
            <button
              onClick={() => setFilterStatus('all')}
              className={`px-3 py-1 text-sm rounded ${filterStatus === 'all' ? 'bg-white shadow-sm' : ''}`}
            >
              All
            </button>
            <button
              onClick={() => setFilterStatus('unpaid')}
              className={`px-3 py-1 text-sm rounded ${filterStatus === 'unpaid' ? 'bg-white shadow-sm' : ''}`}
            >
              Unpaid
            </button>
            <button
              onClick={() => setFilterStatus('overdue')}
              className={`px-3 py-1 text-sm rounded ${filterStatus === 'overdue' ? 'bg-white shadow-sm' : ''}`}
            >
              Overdue
            </button>
            <button
              onClick={() => setFilterStatus('paid')}
              className={`px-3 py-1 text-sm rounded ${filterStatus === 'paid' ? 'bg-white shadow-sm' : ''}`}
            >
              Paid
            </button>
          </div>
          <Button
            onClick={() => setShowAddInvoice(true)}
            size="sm"
            className="bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 text-white gap-2 rounded-lg shadow-md hover:shadow-lg transition-all"
          >
            <Plus className="w-4 h-4" />
            Generate Invoice
          </Button>
        </div>
      </div>

      {/* Modern Excel-style Table */}
      <div className="overflow-hidden rounded-xl border border-gray-200 shadow-sm">
        <table className="w-full">
          <thead>
            <tr className="bg-gradient-to-r from-[#217346] to-[#1a5c37]">
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('invoiceNumber')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Invoice # <SortIcon field="invoiceNumber" />
                </button>
              </th>
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('boarderName')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Boarder Name <SortIcon field="boarderName" />
                </button>
              </th>
              <th className="px-6 py-4 text-center text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('room')} className="flex items-center gap-2 hover:opacity-80 transition-opacity mx-auto">
                  Room <SortIcon field="room" />
                </button>
              </th>
              <th className="px-6 py-4 text-right text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('amount')} className="flex items-center gap-2 hover:opacity-80 transition-opacity ml-auto">
                  Amount <SortIcon field="amount" />
                </button>
              </th>
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('issueDate')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Issue Date <SortIcon field="issueDate" />
                </button>
              </th>
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('dueDate')} className="flex items-center gap-2 hover:opacity-80 transition-opacity">
                  Due Date <SortIcon field="dueDate" />
                </button>
              </th>
              <th className="px-6 py-4 text-center text-sm text-white border-r border-white/10">
                <button onClick={() => handleSort('status')} className="flex items-center gap-2 hover:opacity-80 transition-opacity mx-auto">
                  Status <SortIcon field="status" />
                </button>
              </th>
              <th className="px-6 py-4 text-center text-sm text-white">Actions</th>
            </tr>
          </thead>
          <tbody>
            <AnimatePresence>
              {sortedInvoices.map((invoice, index) => (
                <motion.tr
                  key={invoice.id}
                  initial={{ opacity: 0, x: -20 }}
                  animate={{ opacity: 1, x: 0 }}
                  exit={{ opacity: 0, x: 20 }}
                  transition={{ delay: index * 0.03 }}
                  className={`${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'} hover:bg-blue-50 transition-colors`}
                >
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{invoice.invoiceNumber}</td>
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{invoice.boarderName}</td>
                  <td className="px-6 py-3 text-sm text-center text-gray-800 border-r border-gray-100">{invoice.room}</td>
                  <td className="px-6 py-3 text-sm text-right text-gray-800 border-r border-gray-100">₱{invoice.amount}</td>
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{new Date(invoice.issueDate).toLocaleDateString()}</td>
                  <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{new Date(invoice.dueDate).toLocaleDateString()}</td>
                  <td className="px-6 py-3 text-center border-r border-gray-100">
                    <span className={`inline-block px-3 py-1 text-xs rounded-lg uppercase ${getStatusColor(invoice.status)}`}>
                      {invoice.status}
                    </span>
                  </td>
                  <td className="px-6 py-3 text-center">
                    <div className="flex items-center justify-center gap-1">
                      <Button 
                        variant="ghost" 
                        size="sm" 
                        className="h-8 w-8 p-0 hover:bg-purple-100 rounded-lg"
                        onClick={() => {
                          setSelectedInvoice(invoice);
                          setShowInvoiceDetails(true);
                        }}
                      >
                        <Eye className="w-4 h-4 text-purple-600" />
                      </Button>
                      <Button 
                        variant="ghost" 
                        size="sm" 
                        className="h-8 w-8 p-0 hover:bg-blue-100 rounded-lg"
                        onClick={() => openEditDialog(invoice)}
                      >
                        <Edit className="w-4 h-4 text-gray-600" />
                      </Button>
                      <Button
                        variant="ghost"
                        size="sm"
                        className="h-8 w-8 p-0 text-red-600 hover:bg-red-50 rounded-lg"
                        onClick={() => handleDeleteInvoice(invoice.id)}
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
              <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-200" colSpan={3}>
                TOTAL INVOICES: {invoices.length}
              </td>
              <td className="px-6 py-3 text-sm text-right text-gray-800 border-r border-gray-200">
                ₱{invoices.reduce((sum, inv) => sum + inv.amount, 0)}
              </td>
              <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-200" colSpan={2}>
                UNPAID: {invoices.filter(i => i.status === 'unpaid' || i.status === 'overdue').length}
              </td>
              <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-200" colSpan={2}>
                PAID: {invoices.filter(i => i.status === 'paid').length}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      {/* Add Invoice Dialog */}
      <Dialog open={showAddInvoice} onOpenChange={setShowAddInvoice}>
        <DialogContent className="bg-white rounded-2xl">
          <DialogHeader>
            <DialogTitle className="text-xl">Generate New Invoice</DialogTitle>
          </DialogHeader>
          <div className="space-y-4">
            <div>
              <label className="block text-sm mb-2 text-gray-700">Select Boarder</label>
              <select
                value={newInvoice.boarderId}
                onChange={(e) => {
                  const boarder = boarders.find(b => b.id === e.target.value);
                  setNewInvoice({ 
                    ...newInvoice, 
                    boarderId: e.target.value,
                    amount: boarder ? boarder.rentAmount.toString() : ''
                  });
                }}
                className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#2b579a]/20"
              >
                <option value="">Select a boarder...</option>
                {boarders.filter(b => b.status === 'active').map(boarder => (
                  <option key={boarder.id} value={boarder.id}>
                    {boarder.name} - Room {boarder.room} (₱{boarder.rentAmount})
                  </option>
                ))}
              </select>
              {newInvoice.boarderId && (() => {
                  const { advancedPayments } = useData();
                  const credit = advancedPayments
                    .filter(p => p.tenantId === newInvoice.boarderId && p.status === 'completed')
                    .reduce((sum, p) => sum + (p.amount - p.usedAmount), 0);
                  
                  if (credit > 0) {
                      return (
                          <div className="mt-2 text-xs text-green-600 font-medium flex items-center gap-1">
                              <span>✨ Available Credit: ₱{credit.toLocaleString()}</span>
                              <span className="text-gray-500 font-normal">(Will be auto-applied)</span>
                          </div>
                      );
                  }
                  return null;
              })()}
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Amount (₱)</label>
              <Input
                type="number"
                value={newInvoice.amount}
                onChange={(e) => setNewInvoice({ ...newInvoice, amount: e.target.value })}
                className="rounded-lg"
                placeholder="150"
              />
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div>
                <label className="block text-sm mb-2 text-gray-700">Issue Date</label>
                <Input
                  type="date"
                  value={newInvoice.issueDate}
                  onChange={(e) => setNewInvoice({ ...newInvoice, issueDate: e.target.value })}
                  className="rounded-lg"
                />
              </div>
              <div>
                <label className="block text-sm mb-2 text-gray-700">Due Date</label>
                <Input
                  type="date"
                  value={newInvoice.dueDate}
                  onChange={(e) => setNewInvoice({ ...newInvoice, dueDate: e.target.value })}
                  className="rounded-lg"
                />
              </div>
            </div>
            <div className="flex gap-3 pt-4">
              <Button
                onClick={handleAddInvoice}
                disabled={!newInvoice.boarderId || !newInvoice.amount || !newInvoice.dueDate}
                className="flex-1 bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 rounded-lg disabled:opacity-50"
              >
                Generate Invoice
              </Button>
              <Button
                variant="outline"
                onClick={() => setShowAddInvoice(false)}
                className="flex-1 rounded-lg"
              >
                Cancel
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>

      {/* Edit Invoice Dialog */}
      <Dialog open={showEditInvoice} onOpenChange={setShowEditInvoice}>
        <DialogContent className="bg-white rounded-2xl">
          <DialogHeader>
            <DialogTitle className="text-xl">Edit Invoice</DialogTitle>
          </DialogHeader>
          <div className="space-y-4">
            <div>
              <label className="block text-sm mb-2 text-gray-700">Amount (₱)</label>
              <Input
                type="number"
                value={editForm.amount}
                onChange={(e) => setEditForm({ ...editForm, amount: e.target.value })}
                className="rounded-lg"
              />
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Due Date</label>
              <Input
                type="date"
                value={editForm.dueDate}
                onChange={(e) => setEditForm({ ...editForm, dueDate: e.target.value })}
                className="rounded-lg"
              />
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Status</label>
              <div className="relative">
                <select
                  value={editForm.status}
                  onChange={(e) => setEditForm({ ...editForm, status: e.target.value })}
                  className="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#217346]/20 focus:border-[#217346] appearance-none"
                >
                  <option value="unpaid">Unpaid</option>
                  <option value="paid">Paid</option>
                  <option value="overdue">Overdue</option>
                </select>
                <ChevronDown className="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" />
              </div>
            </div>
            <div className="flex gap-3 pt-4">
              <Button
                onClick={handleUpdateInvoice}
                className="flex-1 bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 rounded-lg"
              >
                Update Invoice
              </Button>
              <Button
                variant="outline"
                onClick={() => setShowEditInvoice(false)}
                className="flex-1 rounded-lg"
              >
                Cancel
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>

      {/* Invoice Details Dialog */}
      <Dialog open={showInvoiceDetails} onOpenChange={setShowInvoiceDetails}>
        <DialogContent className="bg-white rounded-2xl max-w-2xl">
          <DialogHeader>
            <DialogTitle className="text-xl flex items-center gap-2">
              <FileText className="w-5 h-5" />
              Invoice Details - {selectedInvoice?.invoiceNumber}
            </DialogTitle>
          </DialogHeader>
          {selectedInvoice && (
            <div className="space-y-4">
              <div className="grid grid-cols-2 gap-4">
                <div className="p-4 bg-blue-50 rounded-xl">
                  <div className="text-sm text-gray-600">Boarder</div>
                  <div className="text-gray-800">{selectedInvoice.boarderName}</div>
                </div>
                <div className="p-4 bg-blue-50 rounded-xl">
                  <div className="text-sm text-gray-600">Room</div>
                  <div className="text-gray-800">Room {selectedInvoice.room}</div>
                </div>
                <div className="p-4 bg-green-50 rounded-xl">
                  <div className="text-sm text-gray-600">Amount</div>
                  <div className="text-2xl text-gray-800">₱{selectedInvoice.amount}</div>
                </div>
                <div className="p-4 bg-green-50 rounded-xl">
                  <div className="text-sm text-gray-600">Status</div>
                  <span className={`inline-block px-3 py-1 text-sm rounded-lg uppercase ${getStatusColor(selectedInvoice.status)}`}>
                    {selectedInvoice.status}
                  </span>
                </div>
                <div className="p-4 bg-purple-50 rounded-xl">
                  <div className="text-sm text-gray-600">Issue Date</div>
                  <div className="text-gray-800">{new Date(selectedInvoice.issueDate).toLocaleDateString()}</div>
                </div>
                <div className="p-4 bg-purple-50 rounded-xl">
                  <div className="text-sm text-gray-600">Due Date</div>
                  <div className="text-gray-800">{new Date(selectedInvoice.dueDate).toLocaleDateString()}</div>
                </div>
              </div>

              <div>
                <h3 className="text-base mb-2 text-gray-700">Payment History</h3>
                {getInvoicePayments(selectedInvoice.id).length > 0 ? (
                  <div className="space-y-2">
                    {getInvoicePayments(selectedInvoice.id).map((payment) => (
                      <div key={payment.id} className="p-3 bg-green-50 rounded-lg flex justify-between items-center">
                        <div>
                          <div className="text-sm text-gray-800">{payment.receiptNumber}</div>
                          <div className="text-xs text-gray-600">
                            {new Date(payment.paymentDate).toLocaleDateString()} • {payment.method}
                          </div>
                        </div>
                        <div className="text-green-700">₱{payment.amount}</div>
                      </div>
                    ))}
                  </div>
                ) : (
                  <div className="text-sm text-gray-500 text-center py-4">No payments recorded</div>
                )}
              </div>
            </div>
          )}
        </DialogContent>
      </Dialog>
    </motion.div>
  );
}

