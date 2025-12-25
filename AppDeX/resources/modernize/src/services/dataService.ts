import api from '../lib/axios';

// Interfaces for Frontend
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

// --- Mappers ---

const mapRoomFromApi = (data: any): Room => ({
  id: data.id.toString(),
  number: data.room_number,
  rentPerBed: parseFloat(data.monthly_rent || 0),
  totalBeds: data.capacity,
  occupiedBeds: data.tenant_count || 0,
  notes: data.notes || '',
});

const mapRoomToApi = (room: Partial<Room>) => ({
  room_number: room.number,
  monthly_rent: room.rentPerBed,
  capacity: room.totalBeds,
  notes: room.notes,
});

const mapBoarderFromApi = (data: any): Boarder => ({
  id: data.id.toString(),
  name: data.full_name,
  email: data.email || '',
  phone: data.phone || '',
  room: data.room ? data.room.room_number : 'Unassigned',
  roomId: data.room_id?.toString(),
  bed: '1', // Not stored in DB
  moveInDate: data.created_at, // Fallback to creation date
  rentAmount: data.room ? parseFloat(data.room.monthly_rent) : 0, // Fallback to room rent
  status: data.active ? 'active' : 'inactive', // Legacy field support
});

const mapBoarderToApi = (boarder: Partial<Boarder>) => ({
  full_name: boarder.name,
  email: boarder.email,
  phone: boarder.phone,
  room_id: boarder.roomId, 
  status: boarder.status
});

const mapInvoiceFromApi = (data: any): Invoice => ({
  id: data.id.toString(),
  invoiceNumber: `INV-${String(data.id).padStart(3, '0')}`,
  boarderName: data.tenant ? data.tenant.full_name : 'Unknown',
  boarderId: data.tenant_id?.toString(),
  room: data.tenant && data.tenant.room ? data.tenant.room.room_number : 'N/A',
  amount: parseFloat(data.total_amount_payable || data.total_amount || 0),
  dueDate: data.due_date,
  issueDate: data.created_at, // Approximate
  status: data.status,
});

const mapPaymentFromApi = (data: any): Payment => ({
  id: data.id.toString(),
  receiptNumber: data.receipt_no || `RCP-${data.id}`,
  paymentDate: data.payment_date,
  boarderName: data.invoice && data.invoice.tenant ? data.invoice.tenant.full_name : 'Unknown',
  invoiceNumber: data.invoice ? `INV-${String(data.invoice.id).padStart(3, '0')}` : 'N/A',
  invoiceId: data.invoice_id?.toString(),
  amount: parseFloat(data.amount),
  method: data.method as any,
  notes: data.note || '',
});

const mapAdvancedPaymentFromApi = (data: any): AdvancedPayment => ({
  id: data.id.toString(),
  tenantId: data.tenant?.id?.toString() || '',
  tenantName: data.tenant?.full_name || 'Unknown',
  amount: parseFloat(data.amount.toString().replace(/,/g, '')),
  usedAmount: parseFloat(data.used_amount?.toString().replace(/,/g, '') || '0'),
  remainingAmount: parseFloat(data.remaining_amount?.toString().replace(/,/g, '') || data.amount.toString().replace(/,/g, '')),
  paymentDate: data.payment_date,
  method: data.method,
  receiptNumber: data.receipt_no,
  notes: data.note || '',
  status: data.status,
});

export const dataService = {
  // --- Rooms ---
  async getRooms(): Promise<Room[]> {
    const response = await api.get('/rooms');
    const items = response.data.data || response.data;
    return Array.isArray(items) ? items.map(mapRoomFromApi) : [];
  },

  async createRoom(room: Omit<Room, 'id'>): Promise<Room> {
    const response = await api.post('/rooms', mapRoomToApi(room));
    return mapRoomFromApi(response.data.data || response.data);
  },

  async updateRoom(id: string, room: Partial<Room>): Promise<Room> {
    const response = await api.put(`/rooms/${id}`, mapRoomToApi(room));
    return mapRoomFromApi(response.data.data || response.data);
  },

  async deleteRoom(id: string): Promise<void> {
    await api.delete(`/rooms/${id}`);
  },

  // --- Boarders ---
  async getBoarders(): Promise<Boarder[]> {
    const response = await api.get('/tenants');
    const items = response.data.data || response.data;
    return Array.isArray(items) ? items.map(mapBoarderFromApi) : [];
  },

  async createBoarder(boarder: Omit<Boarder, 'id'>): Promise<Boarder> {
    const response = await api.post('/tenants', mapBoarderToApi(boarder));
    return mapBoarderFromApi(response.data.data || response.data);
  },

  async updateBoarder(id: string, boarder: Partial<Boarder>): Promise<Boarder> {
    const response = await api.put(`/tenants/${id}`, mapBoarderToApi(boarder));
    return mapBoarderFromApi(response.data.data || response.data);
  },

  async deleteBoarder(id: string): Promise<void> {
    await api.delete(`/tenants/${id}`);
  },

  // --- Invoices ---
  async getInvoices(): Promise<Invoice[]> {
    const response = await api.get('/invoices');
    const items = response.data.data || response.data;
    return Array.isArray(items) ? items.map(mapInvoiceFromApi) : [];
  },

  async createInvoice(invoice: any): Promise<Invoice> {
    // Transform frontend Invoice request to Backend structure
    const date = new Date(invoice.issueDate || new Date());
    
    const payload = {
      tenant_id: invoice.boarderId,
      period_month: date.getMonth() + 1,
      period_year: date.getFullYear(),
      due_date: invoice.dueDate,
      status: invoice.status || 'unpaid',
      items: [
        { description: 'Rent', amount: invoice.amount }
      ]
    };

    const response = await api.post('/invoices', payload);
    return mapInvoiceFromApi(response.data.data || response.data);
  },

  async updateInvoice(id: string, invoiceData: Partial<Invoice>): Promise<Invoice> {
    const payload: any = { status: invoiceData.status };
    if (invoiceData.amount) payload.total_amount = invoiceData.amount;
    if (invoiceData.dueDate) payload.due_date = invoiceData.dueDate;

    const response = await api.put(`/invoices/${id}`, payload);
    return mapInvoiceFromApi(response.data.data || response.data);
  },

  async deleteInvoice(id: string): Promise<void> {
    await api.delete(`/invoices/${id}`);
  },

  // --- Payments ---
  async getPayments(): Promise<Payment[]> {
    const response = await api.get('/payments');
    const items = response.data.data || response.data;
    return Array.isArray(items) ? items.map(mapPaymentFromApi) : [];
  },

  async createPayment(payment: any): Promise<Payment> {
    const date = new Date(payment.paymentDate);
    const payload = {
      invoice_id: payment.invoiceId,
      amount: payment.amount,
      payment_date: payment.paymentDate,
      period_month: date.getMonth() + 1,
      method: payment.method,
      note: payment.notes,
      status: 'completed'
    };
    
    const response = await api.post('/payments', payload);
    return mapPaymentFromApi(response.data.data || response.data);
  },

  async updatePayment(id: string, paymentData: Partial<Payment>): Promise<Payment> {
    const payload: any = {};
    if (paymentData.amount) payload.amount = paymentData.amount;
    if (paymentData.paymentDate) payload.payment_date = paymentData.paymentDate;
    if (paymentData.method) payload.method = paymentData.method;
    if (paymentData.notes) payload.note = paymentData.notes;

    const response = await api.put(`/payments/${id}`, payload);
    return mapPaymentFromApi(response.data.data || response.data);
  },

  async deletePayment(id: string): Promise<void> {
    await api.delete(`/payments/${id}`);
  },

  // --- Advanced Payments ---
  async getAdvancedPayments(): Promise<AdvancedPayment[]> {
    const response = await api.get('/advanced-payments');
    const items = response.data.data || response.data;
    return Array.isArray(items) ? items.map(mapAdvancedPaymentFromApi) : [];
  },

  async createAdvancedPayment(payment: any): Promise<AdvancedPayment> {
    const payload = {
      tenant_id: payment.tenantId,
      amount: payment.amount,
      payment_date: payment.paymentDate,
      method: payment.method,
      note: payment.notes,
      status: 'completed'
    };
    const response = await api.post('/advanced-payments', payload);
    return mapAdvancedPaymentFromApi(response.data.data || response.data);
  },

  async deleteAdvancedPayment(id: string): Promise<void> {
    await api.delete(`/advanced-payments/${id}`);
  },

  async getAdvancedPaymentStatistics(params?: any): Promise<any> {
    const response = await api.get('/advanced-payments/statistics', { params });
    return response.data.data;
  },
};
