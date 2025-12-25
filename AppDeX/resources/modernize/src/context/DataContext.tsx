import { createContext, useContext } from 'react';

export interface Room {
  id: string;
  number: string;
  rentPerBed: number;
  totalBeds: number;
  occupiedBeds: number;
  notes: string;
}

export interface Boarder {
  id: string;
  name: string;
  email: string;
  phone: string;
  room: string;
  roomId?: string;
  bed: string;
  moveInDate: string;
  rentAmount: number;
  status: 'active' | 'inactive';
}

export interface Invoice {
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

export interface Payment {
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

export interface AdvancedPayment {
  id: string;
  tenantId: string;
  tenantName: string;
  amount: number;
  usedAmount: number;
  remainingAmount: number;
  paymentDate: string;
  method: string;
  receiptNumber: string;
  notes: string;
  status: 'pending' | 'completed' | 'refunded';
}

export interface DataContextType {
  rooms: Room[];
  boarders: Boarder[];
  invoices: Invoice[];
  payments: Payment[];
  advancedPayments: AdvancedPayment[];
  searchQuery: string;
  setSearchQuery: (query: string) => void;
  addRoom: (room: Omit<Room, 'id'>) => Promise<void>;
  updateRoom: (id: string, room: Partial<Room>) => Promise<void>;
  deleteRoom: (id: string) => Promise<void>;
  addBoarder: (boarder: Omit<Boarder, 'id'>) => Promise<void>;
  updateBoarder: (id: string, boarder: Partial<Boarder>) => Promise<void>;
  deleteBoarder: (id: string) => Promise<void>;
  addInvoice: (invoice: Omit<Invoice, 'id' | 'invoiceNumber'>) => Promise<void>;
  updateInvoice: (id: string, invoice: Partial<Invoice>) => Promise<void>;
  deleteInvoice: (id: string) => Promise<void>;
  addPayment: (payment: Omit<Payment, 'id' | 'receiptNumber'>) => Promise<void>;
  updatePayment: (id: string, payment: Partial<Payment>) => Promise<void>;
  deletePayment: (id: string) => Promise<void>;
  addAdvancedPayment: (payment: Omit<AdvancedPayment, 'id' | 'receiptNumber' | 'usedAmount' | 'remainingAmount' | 'tenantName'>) => Promise<void>;
}

export const DataContext = createContext<DataContextType | null>(null);

export const useData = () => {
  const context = useContext(DataContext);
  if (!context) throw new Error('useData must be used within DataProvider');
  return context;
};
