import { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { Plus, Edit, Trash2, ChevronDown, ChevronUp, Eye } from 'lucide-react';
import { Button } from '../ui/button';
import { Input } from '../ui/input';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '../ui/dialog';
import { useData } from '../../context/DataContext';

interface Room {
  id: string;
  number: string;
  rentPerBed: number;
  totalBeds: number;
  occupiedBeds: number;
  notes: string;
}

export default function RoomsManager() {
  const { rooms, addRoom, updateRoom, deleteRoom, searchQuery, boarders } = useData();
  const [sortField, setSortField] = useState<keyof Room>('number');
  const [sortDirection, setSortDirection] = useState<'asc' | 'desc'>('asc');
  const [showAddRoom, setShowAddRoom] = useState(false);
  const [showEditRoom, setShowEditRoom] = useState(false);
  const [showRoomDetails, setShowRoomDetails] = useState(false);
  const [selectedRoom, setSelectedRoom] = useState<Room | null>(null);
  const [newRoom, setNewRoom] = useState({
    number: '',
    rentPerBed: '',
    totalBeds: '',
    notes: ''
  });

  const handleSort = (field: keyof Room) => {
    if (sortField === field) {
      setSortDirection(sortDirection === 'asc' ? 'desc' : 'asc');
    } else {
      setSortField(field);
      setSortDirection('asc');
    }
  };

  const filteredRooms = rooms.filter(room => 
    searchQuery === '' ||
    room.number.toLowerCase().includes(searchQuery.toLowerCase()) ||
    room.notes.toLowerCase().includes(searchQuery.toLowerCase())
  );

  const sortedRooms = [...filteredRooms].sort((a, b) => {
    const aVal = a[sortField];
    const bVal = b[sortField];
    const modifier = sortDirection === 'asc' ? 1 : -1;
    
    if (typeof aVal === 'string' && typeof bVal === 'string') {
      return aVal.localeCompare(bVal) * modifier;
    }
    return ((aVal as number) - (bVal as number)) * modifier;
  });

  const [error, setError] = useState('');

  const handleAddRoom = async () => {
    setError('');
    try {
      await addRoom({
        number: newRoom.number,
        rentPerBed: parseFloat(newRoom.rentPerBed),
        totalBeds: parseInt(newRoom.totalBeds),
        occupiedBeds: 0,
        notes: newRoom.notes
      });
      setShowAddRoom(false);
      setNewRoom({ number: '', rentPerBed: '', totalBeds: '', notes: '' });
    } catch (err: any) {
      setError(err.response?.data?.message || 'Failed to create room');
    }
  };

  const handleUpdateRoom = () => {
    if (selectedRoom) {
      updateRoom(selectedRoom.id, {
        number: newRoom.number,
        rentPerBed: parseFloat(newRoom.rentPerBed),
        totalBeds: parseInt(newRoom.totalBeds),
        notes: newRoom.notes
      });
      setShowEditRoom(false);
      setSelectedRoom(null);
      setNewRoom({ number: '', rentPerBed: '', totalBeds: '', notes: '' });
    }
  };

  const handleDeleteRoom = (id: string) => {
    if (confirm('Are you sure you want to delete this room?')) {
      deleteRoom(id);
    }
  };

  const openEditDialog = (room: Room) => {
    setSelectedRoom(room);
    setNewRoom({
      number: room.number,
      rentPerBed: room.rentPerBed.toString(),
      totalBeds: room.totalBeds.toString(),
      notes: room.notes
    });
    setShowEditRoom(true);
  };

  const getRoomBoarders = (roomNumber: string) => {
    return boarders.filter(b => b.room === roomNumber && b.status === 'active');
  };

  const getStatus = (room: Room) => {
    if (room.occupiedBeds === 0) return 'Available';
    if (room.occupiedBeds === room.totalBeds) return 'Full';
    return 'Partial';
  };

  const getStatusColor = (status: string) => {
    if (status === 'Available') return 'bg-green-100 text-green-700';
    if (status === 'Full') return 'bg-red-100 text-red-700';
    return 'bg-yellow-100 text-yellow-700';
  };

  const SortIcon = ({ field }: { field: keyof Room }) => {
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
        <h2 className="text-xl text-gray-800">Rooms & Beds Database</h2>
        <Button
          onClick={() => setShowAddRoom(true)}
          size="sm"
          className="bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 text-white gap-2 rounded-lg shadow-md hover:shadow-lg transition-all"
        >
          <Plus className="w-4 h-4" />
          Add Room
        </Button>
      </div>

      {/* Modern Excel-style Table */}
      <div className="overflow-hidden rounded-xl border border-gray-200 shadow-sm">
        <table className="w-full">
          <thead>
            <tr className="bg-gradient-to-r from-[#217346] to-[#1a5c37]">
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">
                <button
                  onClick={() => handleSort('number')}
                  className="flex items-center gap-2 hover:opacity-80 transition-opacity"
                >
                  Room Number
                  <SortIcon field="number" />
                </button>
              </th>
              <th className="px-6 py-4 text-right text-sm text-white border-r border-white/10">
                <button
                  onClick={() => handleSort('rentPerBed')}
                  className="flex items-center gap-2 hover:opacity-80 transition-opacity ml-auto"
                >
                  Rent/Bed
                  <SortIcon field="rentPerBed" />
                </button>
              </th>
              <th className="px-6 py-4 text-center text-sm text-white border-r border-white/10">
                <button
                  onClick={() => handleSort('totalBeds')}
                  className="flex items-center gap-2 hover:opacity-80 transition-opacity mx-auto"
                >
                  Total Beds
                  <SortIcon field="totalBeds" />
                </button>
              </th>
              <th className="px-6 py-4 text-center text-sm text-white border-r border-white/10">
                <button
                  onClick={() => handleSort('occupiedBeds')}
                  className="flex items-center gap-2 hover:opacity-80 transition-opacity mx-auto"
                >
                  Occupied
                  <SortIcon field="occupiedBeds" />
                </button>
              </th>
              <th className="px-6 py-4 text-center text-sm text-white border-r border-white/10">Available</th>
              <th className="px-6 py-4 text-center text-sm text-white border-r border-white/10">Status</th>
              <th className="px-6 py-4 text-left text-sm text-white border-r border-white/10">Notes</th>
              <th className="px-6 py-4 text-center text-sm text-white">Actions</th>
            </tr>
          </thead>
          <tbody>
            <AnimatePresence>
              {sortedRooms.map((room, index) => {
                const status = getStatus(room);
                return (
                  <motion.tr
                    key={room.id}
                    initial={{ opacity: 0, x: -20 }}
                    animate={{ opacity: 1, x: 0 }}
                    exit={{ opacity: 0, x: 20 }}
                    transition={{ delay: index * 0.03 }}
                    className={`${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'} hover:bg-blue-50 transition-colors`}
                  >
                    <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-100">{room.number}</td>
                    <td className="px-6 py-3 text-sm text-right text-gray-800 border-r border-gray-100">₱{room.rentPerBed}</td>
                    <td className="px-6 py-3 text-sm text-center text-gray-800 border-r border-gray-100">{room.totalBeds}</td>
                    <td className="px-6 py-3 text-sm text-center text-gray-800 border-r border-gray-100">{room.occupiedBeds}</td>
                    <td className="px-6 py-3 text-sm text-center text-gray-800 border-r border-gray-100">{room.totalBeds - room.occupiedBeds}</td>
                    <td className="px-6 py-3 text-center border-r border-gray-100">
                      <span className={`inline-block px-3 py-1 text-xs rounded-lg ${getStatusColor(status)}`}>
                        {status}
                      </span>
                    </td>
                    <td className="px-6 py-3 text-sm text-gray-600 border-r border-gray-100">{room.notes}</td>
                    <td className="px-6 py-3 text-center">
                      <div className="flex items-center justify-center gap-1">
                        <Button 
                          variant="ghost" 
                          size="sm" 
                          className="h-8 w-8 p-0 hover:bg-purple-100 rounded-lg"
                          onClick={() => {
                            setSelectedRoom(room);
                            setShowRoomDetails(true);
                          }}
                        >
                          <Eye className="w-4 h-4 text-purple-600" />
                        </Button>
                        <Button 
                          variant="ghost" 
                          size="sm" 
                          className="h-8 w-8 p-0 hover:bg-blue-100 rounded-lg"
                          onClick={() => openEditDialog(room)}
                        >
                          <Edit className="w-4 h-4 text-gray-600" />
                        </Button>
                        <Button
                          variant="ghost"
                          size="sm"
                          className="h-8 w-8 p-0 text-red-600 hover:bg-red-50 rounded-lg"
                          onClick={() => handleDeleteRoom(room.id)}
                        >
                          <Trash2 className="w-4 h-4" />
                        </Button>
                      </div>
                    </td>
                  </motion.tr>
                );
              })}
            </AnimatePresence>
            {/* Summary Row */}
            <tr className="bg-gradient-to-r from-gray-100 to-gray-50 font-medium">
              <td className="px-6 py-3 text-sm text-gray-800 border-r border-gray-200">TOTAL</td>
              <td className="px-6 py-3 text-sm text-right text-gray-800 border-r border-gray-200">
                ₱{rooms.length > 0 ? Math.round(rooms.reduce((sum, r) => sum + r.rentPerBed, 0) / rooms.length) : 0}
              </td>
              <td className="px-6 py-3 text-sm text-center text-gray-800 border-r border-gray-200">
                {rooms.reduce((sum, r) => sum + r.totalBeds, 0)}
              </td>
              <td className="px-6 py-3 text-sm text-center text-gray-800 border-r border-gray-200">
                {rooms.reduce((sum, r) => sum + r.occupiedBeds, 0)}
              </td>
              <td className="px-6 py-3 text-sm text-center text-gray-800 border-r border-gray-200">
                {rooms.reduce((sum, r) => sum + (r.totalBeds - r.occupiedBeds), 0)}
              </td>
              <td className="px-6 py-3 border-r border-gray-200" colSpan={3}></td>
            </tr>
          </tbody>
        </table>
      </div>

      {/* Add Room Dialog */}
      <Dialog open={showAddRoom} onOpenChange={setShowAddRoom}>
        <DialogContent className="bg-white rounded-2xl">
          <div className="space-y-4">
            {error && (
              <div className="p-3 bg-red-100 text-red-700 text-sm rounded-lg">
                Failed to edit, Expected 1 occurrence but found 2 for old_string in file: C:\xamppp\htdocs\AppDeX\AppDeX\resources\modernize\src\components\dashboard\RoomsManager.tsx
              </div>
            )}
            <div>
              <label className="block text-sm mb-2 text-gray-700">Room Number</label>
              <Input
                type="text"
                value={newRoom.number}
                onChange={(e) => setNewRoom({ ...newRoom, number: e.target.value })}
                className="rounded-lg"
                placeholder="e.g., 101"
              />
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Rent per Bed (₱)</label>
              <Input
                type="number"
                value={newRoom.rentPerBed}
                onChange={(e) => setNewRoom({ ...newRoom, rentPerBed: e.target.value })}
                className="rounded-lg"
                placeholder="e.g., 150"
              />
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Total Beds</label>
              <Input
                type="number"
                value={newRoom.totalBeds}
                onChange={(e) => setNewRoom({ ...newRoom, totalBeds: e.target.value })}
                className="rounded-lg"
                placeholder="e.g., 4"
              />
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Notes</label>
              <Input
                type="text"
                value={newRoom.notes}
                onChange={(e) => setNewRoom({ ...newRoom, notes: e.target.value })}
                className="rounded-lg"
                placeholder="e.g., Ground floor, near entrance"
              />
            </div>
            <div className="flex gap-3 pt-4">
              <Button
                onClick={handleAddRoom}
                className="flex-1 bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 rounded-lg"
              >
                Add Room
              </Button>
              <Button
                variant="outline"
                onClick={() => setShowAddRoom(false)}
                className="flex-1 rounded-lg"
              >
                Cancel
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>

      {/* Edit Room Dialog */}
      <Dialog open={showEditRoom} onOpenChange={setShowEditRoom}>
        <DialogContent className="bg-white rounded-2xl">
          <DialogHeader>
            <DialogTitle className="text-xl">Edit Room</DialogTitle>
          </DialogHeader>
          <div className="space-y-4">
            <div>
              <label className="block text-sm mb-2 text-gray-700">Room Number</label>
              <Input
                type="text"
                value={newRoom.number}
                onChange={(e) => setNewRoom({ ...newRoom, number: e.target.value })}
                className="rounded-lg"
              />
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Rent per Bed (₱)</label>
              <Input
                type="number"
                value={newRoom.rentPerBed}
                onChange={(e) => setNewRoom({ ...newRoom, rentPerBed: e.target.value })}
                className="rounded-lg"
              />
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Total Beds</label>
              <Input
                type="number"
                value={newRoom.totalBeds}
                onChange={(e) => setNewRoom({ ...newRoom, totalBeds: e.target.value })}
                className="rounded-lg"
              />
            </div>
            <div>
              <label className="block text-sm mb-2 text-gray-700">Notes</label>
              <Input
                type="text"
                value={newRoom.notes}
                onChange={(e) => setNewRoom({ ...newRoom, notes: e.target.value })}
                className="rounded-lg"
              />
            </div>
            <div className="flex gap-3 pt-4">
              <Button
                onClick={handleUpdateRoom}
                className="flex-1 bg-gradient-to-r from-[#217346] to-[#1a5c37] hover:opacity-90 rounded-lg"
              >
                Update Room
              </Button>
              <Button
                variant="outline"
                onClick={() => setShowEditRoom(false)}
                className="flex-1 rounded-lg"
              >
                Cancel
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>

      {/* Room Details Dialog */}
      <Dialog open={showRoomDetails} onOpenChange={setShowRoomDetails}>
        <DialogContent className="bg-white rounded-2xl max-w-2xl">
          <DialogHeader>
            <DialogTitle className="text-xl">Room {selectedRoom?.number} - Details</DialogTitle>
          </DialogHeader>
          {selectedRoom && (
            <div className="space-y-4">
              <div className="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-xl">
                <div>
                  <div className="text-sm text-gray-600">Rent per Bed</div>
                  <div className="text-xl text-gray-800">₱{selectedRoom.rentPerBed}/month</div>
                </div>
                <div>
                  <div className="text-sm text-gray-600">Occupancy</div>
                  <div className="text-xl text-gray-800">{selectedRoom.occupiedBeds}/{selectedRoom.totalBeds} beds</div>
                </div>
              </div>

              <div>
                <h3 className="text-base mb-2 text-gray-700">Current Boarders</h3>
                {getRoomBoarders(selectedRoom.number).length > 0 ? (
                  <div className="space-y-2">
                    {getRoomBoarders(selectedRoom.number).map((boarder, index) => (
                      <div key={index} className="p-3 bg-blue-50 rounded-lg flex justify-between items-center">
                        <div>
                          <div className="text-sm text-gray-800">{boarder.name}</div>
                          <div className="text-xs text-gray-600">Bed {boarder.bed} • ₱{boarder.rentAmount}/month</div>
                        </div>
                        <span className="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Active</span>
                      </div>
                    ))}
                  </div>
                ) : (
                  <div className="text-sm text-gray-500 text-center py-4">No boarders in this room</div>
                )}
              </div>

              {selectedRoom.notes && (
                <div className="p-4 bg-blue-50 rounded-xl">
                  <div className="text-sm text-gray-600 mb-1">Notes</div>
                  <div className="text-gray-800">{selectedRoom.notes}</div>
                </div>
              )}
            </div>
          )}
        </DialogContent>
      </Dialog>
    </motion.div>
  );
}

