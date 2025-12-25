import { useState, createContext, useContext } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import {
  Home,
  Users,
  FileText,
  CreditCard,
  TrendingUp,
  Bed,
  LogOut,
  Search,
  Plus,
  Download,
  Upload,
  Filter,
  Grid3x3
} from 'lucide-react';
import DashboardHome from './dashboard/DashboardHome';
import RoomsManager from './dashboard/RoomsManager';
import BoardersManager from './dashboard/BoardersManager';
import InvoicesManager from './dashboard/InvoicesManager';
import PaymentsManager from './dashboard/PaymentsManager';
import AnalyticsView from './dashboard/AnalyticsView';
import { Button } from './ui/button';
import { Input } from './ui/input';

interface DashboardProps {
  onLogout: () => void;
}

type Page = 'home' | 'rooms' | 'boarders' | 'invoices' | 'payments' | 'analytics';

// Global data context
interface Room {
  id: string;
  number: string;
  rentPerBed: number;
  totalBeds: number;
  occupiedBeds: number;
  notes: string;
}

interface Boarder {
  id: string;
  name: string;
  email: string;
  phone: string;
  room: string;
  bed: string;
  moveInDate: string;
  rentAmount: number;
  status: 'active' | 'inactive';
}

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

interface DataContextType {
  rooms: Room[];
  boarders: Boarder[];
  invoices: Invoice[];
  payments: Payment[];
  searchQuery: string;
  setSearchQuery: (query: string) => void;
  addRoom: (room: Omit<Room, 'id'>) => void;
  updateRoom: (id: string, room: Partial<Room>) => void;
  deleteRoom: (id: string) => void;
  addBoarder: (boarder: Omit<Boarder, 'id'>) => void;
  updateBoarder: (id: string, boarder: Partial<Boarder>) => void;
  deleteBoarder: (id: string) => void;
  addInvoice: (invoice: Omit<Invoice, 'id' | 'invoiceNumber'>) => void;
  updateInvoice: (id: string, invoice: Partial<Invoice>) => void;
  deleteInvoice: (id: string) => void;
  addPayment: (payment: Omit<Payment, 'id' | 'receiptNumber'>) => void;
  updatePayment: (id: string, payment: Partial<Payment>) => void;
  deletePayment: (id: string) => void;
}

const DataContext = createContext<DataContextType | null>(null);

export const useData = () => {
  const context = useContext(DataContext);
  if (!context) throw new Error('useData must be used within DataProvider');
  return context;
};

export default function Dashboard({ onLogout }: DashboardProps) {
  const [currentPage, setCurrentPage] = useState<Page>('home');
  const [searchQuery, setSearchQuery] = useState('');

  // Get current user
  const getCurrentUser = () => {
    const userStr = localStorage.getItem('bhousekeeper_current_user');
    if (userStr) {
      const user = JSON.parse(userStr);
      return user.name || 'Admin User';
    }
    return 'Admin User';
  };

  const userName = getCurrentUser();

  // Global state
  const [rooms, setRooms] = useState<Room[]>([
    { id: '1', number: '101', rentPerBed: 150, totalBeds: 4, occupiedBeds: 3, notes: 'Ground floor, near entrance' },
    { id: '2', number: '102', rentPerBed: 200, totalBeds: 2, occupiedBeds: 0, notes: 'Private bathroom' },
    { id: '3', number: '103', rentPerBed: 180, totalBeds: 4, occupiedBeds: 4, notes: 'Corner room' },
    { id: '4', number: '201', rentPerBed: 160, totalBeds: 3, occupiedBeds: 2, notes: 'Second floor' },
    { id: '5', number: '202', rentPerBed: 170, totalBeds: 4, occupiedBeds: 1, notes: 'Balcony view' },
    { id: '6', number: '203', rentPerBed: 150, totalBeds: 4, occupiedBeds: 3, notes: 'Shared bathroom' },
  ]);

  const [boarders, setBoarders] = useState<Boarder[]>([
    { id: '1', name: 'John Smith', email: 'john@email.com', phone: '555-0101', room: '101', bed: '2', moveInDate: '2024-01-15', rentAmount: 150, status: 'active' },
    { id: '2', name: 'Sarah Johnson', email: 'sarah@email.com', phone: '555-0102', room: '103', bed: '1', moveInDate: '2024-02-01', rentAmount: 180, status: 'active' },
    { id: '3', name: 'Mike Davis', email: 'mike@email.com', phone: '555-0103', room: '205', bed: '3', moveInDate: '2024-01-20', rentAmount: 170, status: 'active' },
    { id: '4', name: 'Emma Wilson', email: 'emma@email.com', phone: '555-0104', room: '102', bed: '1', moveInDate: '2024-03-10', rentAmount: 200, status: 'active' },
    { id: '5', name: 'David Brown', email: 'david@email.com', phone: '555-0105', room: '201', bed: '2', moveInDate: '2024-02-15', rentAmount: 160, status: 'inactive' },
    { id: '6', name: 'Lisa Anderson', email: 'lisa@email.com', phone: '555-0106', room: '203', bed: '1', moveInDate: '2024-01-05', rentAmount: 150, status: 'active' },
  ]);

  const [invoices, setInvoices] = useState<Invoice[]>([
    { id: '1', invoiceNumber: 'INV-001', boarderName: 'John Smith', boarderId: '1', room: '101', amount: 150, issueDate: '2024-11-01', dueDate: '2024-12-01', status: 'paid' },
    { id: '2', invoiceNumber: 'INV-002', boarderName: 'Sarah Johnson', boarderId: '2', room: '103', amount: 180, issueDate: '2024-11-01', dueDate: '2024-12-01', status: 'unpaid' },
    { id: '3', invoiceNumber: 'INV-003', boarderName: 'Mike Davis', boarderId: '3', room: '205', amount: 170, issueDate: '2024-11-01', dueDate: '2024-11-15', status: 'overdue' },
    { id: '4', invoiceNumber: 'INV-004', boarderName: 'Emma Wilson', boarderId: '4', room: '102', amount: 200, issueDate: '2024-11-01', dueDate: '2024-12-05', status: 'unpaid' },
  ]);

  const [payments, setPayments] = useState<Payment[]>([
    { id: '1', receiptNumber: 'RCP-001', paymentDate: '2024-11-23', boarderName: 'John Smith', invoiceNumber: 'INV-001', invoiceId: '1', amount: 150, method: 'cash', notes: '' },
    { id: '2', receiptNumber: 'RCP-002', paymentDate: '2024-11-22', boarderName: 'Sarah Johnson', invoiceNumber: 'INV-002', invoiceId: '2', amount: 180, method: 'bank-transfer', notes: '' },
  ]);

  const navigation = [
    { id: 'home', label: 'Dashboard', icon: Home },
    { id: 'rooms', label: 'Rooms & Beds', icon: Bed },
    { id: 'boarders', label: 'Boarders', icon: Users },
    { id: 'invoices', label: 'Invoices', icon: FileText },
    { id: 'payments', label: 'Payments', icon: CreditCard },
    { id: 'analytics', label: 'Analytics', icon: TrendingUp },
  ];

  // CRUD functions
  const addRoom = (room: Omit<Room, 'id'>) => {
    setRooms([...rooms, { ...room, id: Date.now().toString() }]);
  };

  const updateRoom = (id: string, roomData: Partial<Room>) => {
    setRooms(rooms.map(r => r.id === id ? { ...r, ...roomData } : r));
  };

  const deleteRoom = (id: string) => {
    setRooms(rooms.filter(r => r.id !== id));
  };

  const addBoarder = (boarder: Omit<Boarder, 'id'>) => {
    const newBoarder = { ...boarder, id: Date.now().toString() };
    setBoarders([...boarders, newBoarder]);
    
    // Update room occupancy
    const room = rooms.find(r => r.number === boarder.room);
    if (room) {
      updateRoom(room.id, { occupiedBeds: room.occupiedBeds + 1 });
    }
  };

  const updateBoarder = (id: string, boarderData: Partial<Boarder>) => {
    const oldBoarder = boarders.find(b => b.id === id);
    setBoarders(boarders.map(b => b.id === id ? { ...b, ...boarderData } : b));
    
    // Update room occupancy if room changed
    if (boarderData.room && oldBoarder && boarderData.room !== oldBoarder.room) {
      const oldRoom = rooms.find(r => r.number === oldBoarder.room);
      const newRoom = rooms.find(r => r.number === boarderData.room);
      if (oldRoom) updateRoom(oldRoom.id, { occupiedBeds: oldRoom.occupiedBeds - 1 });
      if (newRoom) updateRoom(newRoom.id, { occupiedBeds: newRoom.occupiedBeds + 1 });
    }
  };

  const deleteBoarder = (id: string) => {
    const boarder = boarders.find(b => b.id === id);
    setBoarders(boarders.filter(b => b.id !== id));
    
    // Update room occupancy
    if (boarder) {
      const room = rooms.find(r => r.number === boarder.room);
      if (room && room.occupiedBeds > 0) {
        updateRoom(room.id, { occupiedBeds: room.occupiedBeds - 1 });
      }
    }
  };

  const addInvoice = (invoice: Omit<Invoice, 'id' | 'invoiceNumber'>) => {
    const invoiceNumber = `INV-${String(invoices.length + 1).padStart(3, '0')}`;
    setInvoices([...invoices, { ...invoice, id: Date.now().toString(), invoiceNumber }]);
  };

  const updateInvoice = (id: string, invoiceData: Partial<Invoice>) => {
    setInvoices(invoices.map(i => i.id === id ? { ...i, ...invoiceData } : i));
  };

  const deleteInvoice = (id: string) => {
    setInvoices(invoices.filter(i => i.id !== id));
  };

  const addPayment = (payment: Omit<Payment, 'id' | 'receiptNumber'>) => {
    const receiptNumber = `RCP-${String(payments.length + 1).padStart(3, '0')}`;
    const newPayment = { ...payment, id: Date.now().toString(), receiptNumber };
    setPayments([newPayment, ...payments]);
    
    // Update invoice status to paid
    if (payment.invoiceId) {
      updateInvoice(payment.invoiceId, { status: 'paid' });
    }
  };

  const updatePayment = (id: string, paymentData: Partial<Payment>) => {
    setPayments(payments.map(p => p.id === id ? { ...p, ...paymentData } : p));
  };

  const deletePayment = (id: string) => {
    setPayments(payments.filter(p => p.id !== id));
  };

  const handleExport = () => {
    const data = { rooms, boarders, invoices, payments };
    const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `appdex-export-${new Date().toISOString().split('T')[0]}.json`;
    a.click();
  };

  const dataContextValue: DataContextType = {
    rooms,
    boarders,
    invoices,
    payments,
    searchQuery,
    setSearchQuery,
    addRoom,
    updateRoom,
    deleteRoom,
    addBoarder,
    updateBoarder,
    deleteBoarder,
    addInvoice,
    updateInvoice,
    deleteInvoice,
    addPayment,
    updatePayment,
    deletePayment,
  };

  return (
    <DataContext.Provider value={dataContextValue}>
      <div className="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
        {/* Modern Excel-style Header */}
        <div className="bg-white shadow-sm border-b border-gray-200">
          {/* Top Bar with Gradient */}
          <div className="h-14 bg-gradient-to-r from-[#BCCBC9] to-[#AABBB6] flex items-center px-6 justify-between">
            <div className="flex items-center gap-3">
              <motion.div 
                className="w-9 h-9 bg-white rounded-lg flex items-center justify-center shadow-md"
                whileHover={{ scale: 1.05 }}
              >
                <Home className="w-5 h-5 text-[#545B5A]" />
              </motion.div>
              <h1 className="text-xl text-white">AppDeX</h1>
            </div>
            
            <div className="flex items-center gap-4">
              <Input
                type="search"
                placeholder="Search everything..."
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                className="w-80 h-9 bg-white/90 border-white/20 placeholder:text-gray-500 focus:border-white focus:ring-white/30 rounded-lg"
                icon={<Search className="w-4 h-4 text-gray-500" />}
              />
              
              <div className="flex items-center gap-4">
                <span className="text-white/90 text-sm">{userName}</span>
                <Button
                  variant="ghost"
                  size="sm"
                  onClick={onLogout}
                  className="text-white hover:bg-white/20 h-9 rounded-lg"
                >
                  <LogOut className="w-4 h-4 mr-2" />
                  Logout
                </Button>
              </div>
            </div>
          </div>

          {/* Ribbon Tabs */}
          <div className="h-12 bg-white flex items-center px-6 gap-1">
            {navigation.map((item) => (
              <motion.button
                key={item.id}
                onClick={() => setCurrentPage(item.id as Page)}
                className={`px-4 h-9 flex items-center gap-2 text-sm rounded-lg transition-all ${
                  currentPage === item.id
                    ? 'bg-gradient-to-r from-[#BCCBC9] to-[#AABBB6] text-white shadow-lg'
                    : 'text-gray-600 hover:bg-gray-100'
                }`}
                whileHover={{ scale: 1.05 }}
                whileTap={{ scale: 0.95 }}
              >
                <item.icon className="w-4 h-4" />
                <span>{item.label}</span>
              </motion.button>
            ))}
          </div>

          {/* Ribbon Toolbar */}
          <motion.div 
            className="h-16 bg-gradient-to-r from-white to-gray-50 border-t border-gray-200 flex items-center px-6 gap-3"
            initial={{ opacity: 0, y: -10 }}
            animate={{ opacity: 1, y: 0 }}
          >
            <Button 
              size="sm" 
              onClick={handleExport}
              className="bg-gradient-to-r from-[#545B5A] to-[#AABBB6] hover:opacity-90 text-white h-10 gap-2 rounded-lg shadow-md hover:shadow-lg transition-all"
            >
              <Download className="w-4 h-4" />
              Export Data
            </Button>
          </motion.div>
        </div>

        {/* Main Content */}
        <main className="p-6">
          <motion.div 
            className="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden"
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
          >
            <AnimatePresence mode="wait">
              {currentPage === 'home' && <DashboardHome key="home" />}
              {currentPage === 'rooms' && <RoomsManager key="rooms" />}
              {currentPage === 'boarders' && <BoardersManager key="boarders" />}
              {currentPage === 'invoices' && <InvoicesManager key="invoices" />}
              {currentPage === 'payments' && <PaymentsManager key="payments" />}
              {currentPage === 'analytics' && <AnalyticsView key="analytics" />}
            </AnimatePresence>
          </motion.div>
        </main>
      </div>
    </DataContext.Provider>
  );
}