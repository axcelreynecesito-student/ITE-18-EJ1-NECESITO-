import { useState, useEffect } from 'react';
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
  Download
} from 'lucide-react';
import DashboardHome from './dashboard/DashboardHome';
import RoomsManager from './dashboard/RoomsManager';
import BoardersManager from './dashboard/BoardersManager';
import InvoicesManager from './dashboard/InvoicesManager';
import PaymentsManager from './dashboard/PaymentsManager';
import AnalyticsView from './dashboard/AnalyticsView';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { dataService } from '../services/dataService';
import { authService } from '../services/authService';
import { DataContext, DataContextType, Room, Boarder, Invoice, Payment, AdvancedPayment } from '../context/DataContext';

interface DashboardProps {
  onLogout: () => void;
}

type Page = 'home' | 'rooms' | 'boarders' | 'invoices' | 'payments' | 'analytics';

export default function Dashboard({ onLogout }: DashboardProps) {
  const [currentPage, setCurrentPage] = useState<Page>('home');
  const [searchQuery, setSearchQuery] = useState('');
  const [userName, setUserName] = useState('User');

  // Global state
  const [rooms, setRooms] = useState<Room[]>([]);
  const [boarders, setBoarders] = useState<Boarder[]>([]);
  const [invoices, setInvoices] = useState<Invoice[]>([]);
  const [payments, setPayments] = useState<Payment[]>([]);
  const [advancedPayments, setAdvancedPayments] = useState<AdvancedPayment[]>([]);

  useEffect(() => {
    const user = authService.getCurrentUser();
    if (user) setUserName(user.name);

    fetchData();
  }, []);

  const fetchData = async () => {
    try {
      const [roomsData, boardersData, invoicesData, paymentsData, advancedPaymentsData] = await Promise.all([
        dataService.getRooms(),
        dataService.getBoarders(),
        dataService.getInvoices(),
        dataService.getPayments(),
        dataService.getAdvancedPayments()
      ]);
      setRooms(roomsData);
      setBoarders(boardersData);
      setInvoices(invoicesData);
      setPayments(paymentsData);
      setAdvancedPayments(advancedPaymentsData);
    } catch (error) {
      console.error('Error fetching data:', error);
    }
  };

  const handleLogout = async () => {
    await authService.logout();
    onLogout();
  };

  const navigation = [
    { id: 'home', label: 'Dashboard', icon: Home },
    { id: 'rooms', label: 'Rooms & Beds', icon: Bed },
    { id: 'boarders', label: 'Boarders', icon: Users },
    { id: 'invoices', label: 'Invoices', icon: FileText },
    { id: 'payments', label: 'Payments', icon: CreditCard },
    { id: 'analytics', label: 'Analytics', icon: TrendingUp },
  ];

  // CRUD functions
  const addRoom = async (room: Omit<Room, 'id'>) => {
    try {
      const newRoom = await dataService.createRoom(room);
      setRooms([...rooms, newRoom]);
    } catch (error) {
      console.error('Error adding room:', error);
    }
  };

  const updateRoom = async (id: string, roomData: Partial<Room>) => {
    try {
      const updatedRoom = await dataService.updateRoom(id, roomData);
      setRooms(rooms.map(r => r.id === id ? updatedRoom : r));
    } catch (error) {
      console.error('Error updating room:', error);
    }
  };

  const deleteRoom = async (id: string) => {
    try {
      await dataService.deleteRoom(id);
      setRooms(rooms.filter(r => r.id !== id));
    } catch (error) {
      console.error('Error deleting room:', error);
    }
  };

  const addBoarder = async (boarder: Omit<Boarder, 'id'>) => {
    if (!boarder.roomId && boarder.room) {
      const room = rooms.find(r => r.number === boarder.room);
      if (room) {
        boarder = { ...boarder, roomId: room.id };
      }
    }
    try {
      const newBoarder = await dataService.createBoarder(boarder);
      setBoarders([...boarders, newBoarder]);
      const updatedRooms = await dataService.getRooms();
      setRooms(updatedRooms);
    } catch (error) {
      console.error('Error adding boarder:', error);
    }
  };

  const updateBoarder = async (id: string, boarderData: Partial<Boarder>) => {
    if (boarderData.room && !boarderData.roomId) {
      const room = rooms.find(r => r.number === boarderData.room);
      if (room) {
        boarderData = { ...boarderData, roomId: room.id };
      }
    }
    try {
      const updatedBoarder = await dataService.updateBoarder(id, boarderData);
      setBoarders(boarders.map(b => b.id === id ? updatedBoarder : b));
      const updatedRooms = await dataService.getRooms();
      setRooms(updatedRooms);
    } catch (error) {
      console.error('Error updating boarder:', error);
    }
  };

  const deleteBoarder = async (id: string) => {
    try {
      await dataService.deleteBoarder(id);
      setBoarders(boarders.filter(b => b.id !== id));
      const updatedRooms = await dataService.getRooms();
      setRooms(updatedRooms);
    } catch (error) {
      console.error('Error deleting boarder:', error);
    }
  };

  const addInvoice = async (invoice: Omit<Invoice, 'id' | 'invoiceNumber'>) => {
    try {
      const newInvoice = await dataService.createInvoice(invoice);
      setInvoices([...invoices, newInvoice]);
      
      // Refresh payments and advanced payments in case auto-pay logic triggered
      const updatedPayments = await dataService.getPayments();
      setPayments(updatedPayments);

      const updatedAdvancedPayments = await dataService.getAdvancedPayments();
      setAdvancedPayments(updatedAdvancedPayments);
      
    } catch (error) {
      console.error('Error adding invoice:', error);
    }
  };

  const updateInvoice = async (id: string, invoiceData: Partial<Invoice>) => {
    try {
      const updatedInvoice = await dataService.updateInvoice(id, invoiceData);
      setInvoices(invoices.map(i => i.id === id ? updatedInvoice : i));
    } catch (error) {
      console.error('Error updating invoice:', error);
    }
  };

  const deleteInvoice = async (id: string) => {
    try {
      await dataService.deleteInvoice(id);
      setInvoices(invoices.filter(i => i.id !== id));
    } catch (error) {
      console.error('Error deleting invoice:', error);
    }
  };

  const addPayment = async (payment: Omit<Payment, 'id' | 'receiptNumber'>) => {
    try {
      const newPayment = await dataService.createPayment(payment);
      setPayments([newPayment, ...payments]);
      const updatedInvoices = await dataService.getInvoices();
      setInvoices(updatedInvoices);
    } catch (error) {
      console.error('Error adding payment:', error);
    }
  };

  const updatePayment = async (id: string, paymentData: Partial<Payment>) => {
    try {
      console.log('Update payment not fully implemented in backend yet');
    } catch (error) {
      console.error('Error updating payment:', error);
    }
  };

  const deletePayment = async (id: string) => {
    try {
      console.log('Delete payment not fully implemented');
    } catch (error) {
      console.error('Error deleting payment:', error);
    }
  };

  const addAdvancedPayment = async (payment: Omit<AdvancedPayment, 'id' | 'receiptNumber' | 'usedAmount' | 'remainingAmount' | 'tenantName'>) => {
    try {
      const newPayment = await dataService.createAdvancedPayment(payment);
      setAdvancedPayments([newPayment, ...advancedPayments]);
      
      // Refresh invoices as they might have been paid by this advance
      const updatedInvoices = await dataService.getInvoices();
      setInvoices(updatedInvoices);
      
      // Also refresh payments to show the "applied" records
      const updatedPayments = await dataService.getPayments();
      setPayments(updatedPayments);
    } catch (error) {
      console.error('Error adding advanced payment:', error);
    }
  };

  const handleExport = () => {
    const data = { rooms, boarders, invoices, payments, advancedPayments };
    const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `bhousekeeper-export-${new Date().toISOString().split('T')[0]}.json`;
    a.click();
  };

  const dataContextValue: DataContextType = {
    rooms,
    boarders,
    invoices,
    payments,
    advancedPayments,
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
    addAdvancedPayment,
  };

  return (
    <DataContext.Provider value={dataContextValue}>
      <div className='min-h-screen bg-gradient-to-br from-gray-50 to-gray-100'>
        {/* Modern Excel-style Header */}
        <div className='bg-white shadow-sm border-b border-gray-200'>
          {/* Top Bar with Gradient */}
          <div className='h-14 bg-gradient-to-r from-[#BCCBC9] to-[#AABBB6] flex items-center px-6 justify-between'>
            <div className='flex items-center gap-3'>
              <motion.div
                className='w-9 h-9 bg-white rounded-lg flex items-center justify-center shadow-md'
                whileHover={{ scale: 1.05 }}
              >
                <Home className='w-5 h-5 text-[#545B5A]' />
              </motion.div>
              <h1 className='text-xl text-white'>Bhousekeeper</h1>
            </div>

            <div className='flex items-center gap-4'>
              <Input
                type='search'
                placeholder='Search everything...'
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                className='w-80 h-9 bg-white/90 border-white/20 placeholder:text-gray-500 focus:border-white focus:ring-white/30 rounded-lg'
                icon={<Search className='w-4 h-4 text-gray-500' />}
              />

              <div className='flex items-center gap-4'>
                <span className='text-white/90 text-sm'>{userName}</span>
                <Button
                  variant='ghost'
                  size='sm'
                  onClick={handleLogout}
                  className='text-white hover:bg-white/20 h-9 rounded-lg'
                >
                  <LogOut className='w-4 h-4 mr-2' />
                  Logout
                </Button>
              </div>
            </div>
          </div>

          {/* Ribbon Tabs */}
          <div className='h-12 bg-white flex items-center px-6 gap-1'>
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
                <item.icon className='w-4 h-4' />
                <span>{item.label}</span>
              </motion.button>
            ))}
          </div>

          {/* Ribbon Toolbar */}
          <motion.div
            className='h-16 bg-gradient-to-r from-white to-gray-50 border-t border-gray-200 flex items-center px-6 gap-3'
            initial={{ opacity: 0, y: -10 }}
            animate={{ opacity: 1, y: 0 }}
          >
            <Button
              size='sm'
              onClick={handleExport}
              className='bg-gradient-to-r from-[#545B5A] to-[#AABBB6] hover:opacity-90 text-white h-10 gap-2 rounded-lg shadow-md hover:shadow-lg transition-all'
            >
              <Download className='w-4 h-4' />
              Export Data
            </Button>
          </motion.div>
        </div>

        {/* Main Content */}
        <main className='p-6'>
          <motion.div
            className='bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden'
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
          >
            <AnimatePresence mode='wait'>
              {currentPage === 'home' && <DashboardHome key='home' />}
              {currentPage === 'rooms' && <RoomsManager key='rooms' />}
              {currentPage === 'boarders' && <BoardersManager key='boarders' />}
              {currentPage === 'invoices' && <InvoicesManager key='invoices' />}
              {currentPage === 'payments' && <PaymentsManager key='payments' />}
              {currentPage === 'analytics' && <AnalyticsView key='analytics' />}
            </AnimatePresence>
          </motion.div>
        </main>
      </div>
    </DataContext.Provider>
  );
}
