import { ToastManager } from '../core/toast.js';
import { API } from '../../utils/api.js';

export class ContactManager {
    static async updateStatus(contactId, status) {
        try {
            const data = await API.patch(`/admin/contacts/${contactId}/status`, { status });

            if (data.success) {
                ToastManager.success('Status updated successfully');
                // Refresh the page to show updated status
                setTimeout(() => location.reload(), 1000);
            } else {
                ToastManager.error(data.message || 'Failed to update status');
            }
        } catch (error) {
            console.error('Error updating contact status:', error);
            ToastManager.error('Failed to update status');
        }
    }

    static async markAsRead(contactId) {
        return this.updateStatus(contactId, 'read');
    }

    static async markAsReplied(contactId) {
        return this.updateStatus(contactId, 'replied');
    }

    static async markAllAsRead() {
        try {
            const data = await API.patch('/admin/contacts/mark-all-read');

            if (data.success) {
                ToastManager.success(`تم تحديد ${data.count} رسالة كمقروءة`);
                // Refresh the page to show updated statuses
                setTimeout(() => location.reload(), 1000);
            } else {
                ToastManager.error(data.message || 'Failed to mark all as read');
            }
        } catch (error) {
            console.error('Error marking all as read:', error);
            ToastManager.error('فشل في تحديد كل الرسائل كمقروءة');
        }
    }
}
