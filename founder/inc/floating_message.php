<?php
require_once '../config/session.php';

// Only show floating messages for logged-in users
if (!isLoggedIn()) {
    return;
}
?>

<!-- Floating Message Icon -->
<div id="floating-message-icon" class="floating-message-icon">
    <i class="fas fa-comments"></i>
    <span id="message-notification-badge" class="message-notification-badge" style="display: none;">0</span>
</div>

<!-- Message Modal -->
<div id="message-modal" class="message-modal-overlay">
    <div class="message-modal-container">
        <!-- Modal Header -->
        <div class="message-modal-header">
            <h3>Messages</h3>
            <button class="message-modal-close" id="message-modal-close">&times;</button>
        </div>
        
        <!-- Modal Content -->
        <div class="message-modal-content">
            <!-- Conversation List -->
            <div class="conversation-list" id="conversation-list">
                <div class="conversation-header">
                    <button class="new-message-btn" id="new-message-btn">
                        <i class="fas fa-plus"></i> New Message
                    </button>
                </div>
                <div class="conversations" id="conversations">
                    <div class="loading-indicator">Loading conversations...</div>
                </div>
            </div>
            
            <!-- Message View -->
            <div class="message-view" id="message-view">
                <div class="message-header" id="message-header" style="display: none;">
                    <button class="back-to-conversations" id="back-to-conversations">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <div class="conversation-info">
                        <img src="" alt="" class="conversation-avatar" id="conversation-avatar">
                        <div class="conversation-details">
                            <div class="conversation-name" id="conversation-name"></div>
                            <div class="conversation-rank" id="conversation-rank"></div>
                        </div>
                    </div>
                </div>
                
                <div class="messages-container" id="messages-container">
                    <div class="select-conversation">
                        Select a conversation to start messaging
                    </div>
                </div>
                
                <div class="message-input-area" id="message-input-area" style="display: none;">
                    <div class="message-input-container">
                        <textarea id="message-input" placeholder="Type your message..." rows="1"></textarea>
                        <button id="send-message-btn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- New Message Modal -->
        <div class="new-message-modal" id="new-message-modal" style="display: none;">
            <div class="new-message-header">
                <h4>New Message</h4>
                <button class="close-new-message" id="close-new-message">&times;</button>
            </div>
            <div class="user-selection" id="user-selection">
                <div class="search-users">
                    <input type="text" id="user-search" placeholder="Search users...">
                </div>
                <div class="users-list" id="users-list">
                    <div class="loading-indicator">Loading users...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Floating Message Icon Styles */
.floating-message-icon {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(0, 212, 255, 0.4);
    transition: all 0.3s ease;
    z-index: 1000;
    color: white;
    font-size: 24px;
}

.floating-message-icon.left-positioned {
    bottom: 30px;
    left: 30px;
    right: auto;
}

.floating-message-icon:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 25px rgba(0, 212, 255, 0.6);
}

.message-notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ff4757;
    color: white;
    border-radius: 50%;
    min-width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
    border: 2px solid white;
}

/* Message Modal Styles */
.message-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    z-index: 2000;
    backdrop-filter: blur(5px);
}

.message-modal-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
    border: 2px solid #00d4ff;
    border-radius: 12px;
    width: 90%;
    max-width: 900px;
    height: 80%;
    max-height: 600px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.message-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    border-bottom: 1px solid #444;
    background: rgba(0, 212, 255, 0.1);
}

.message-modal-header h3 {
    margin: 0;
    color: #ffffff;
    font-size: 24px;
    font-weight: 600;
}

.message-modal-close {
    background: none;
    border: none;
    color: #cccccc;
    font-size: 28px;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.message-modal-close:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.1);
}

.message-modal-content {
    display: flex;
    flex: 1;
    overflow: hidden;
}

/* Conversation List Styles */
.conversation-list {
    width: 300px;
    border-right: 1px solid #444;
    display: flex;
    flex-direction: column;
    background: rgba(255, 255, 255, 0.02);
}

.conversation-header {
    padding: 15px;
    border-bottom: 1px solid #444;
}

.new-message-btn {
    width: 100%;
    padding: 12px;
    background: linear-gradient(90deg, #00d4ff, #0099cc);
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.new-message-btn:hover {
    background: linear-gradient(90deg, #0099cc, #0077aa);
    transform: translateY(-1px);
}

.conversations {
    flex: 1;
    overflow-y: auto;
    padding: 10px 0;
}

.conversation-item {
    display: flex;
    align-items: center;
    padding: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.conversation-item:hover {
    background: rgba(255, 255, 255, 0.05);
}

.conversation-item.active {
    background: rgba(0, 212, 255, 0.1);
    border-left: 3px solid #00d4ff;
}

.conversation-item.unread {
    background: rgba(0, 150, 255, 0.15);
    border-left: 3px solid #0096ff;
    box-shadow: inset 0 0 10px rgba(0, 150, 255, 0.1);
}

.conversation-item.unread:hover {
    background: rgba(0, 150, 255, 0.2);
}

.conversation-item.unread .name {
    color: #ffffff;
    font-weight: 700;
}

.conversation-item .avatar {
    width: 45px;
    height: 45px;
    border-radius: 8px;
    object-fit: cover;
    border: 2px solid #444;
    margin-right: 12px;
}

.conversation-item .info {
    flex: 1;
}

.conversation-item .name {
    color: #ffffff;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 4px;
}

.conversation-item .last-message {
    color: #888;
    font-size: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.conversation-item .unread-badge {
    background: #ff4757;
    color: white;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: bold;
}

/* Message View Styles */
.message-view {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.message-header {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #444;
    background: rgba(255, 255, 255, 0.02);
}

.back-to-conversations {
    background: none;
    border: none;
    color: #cccccc;
    font-size: 18px;
    cursor: pointer;
    padding: 8px;
    margin-right: 15px;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.back-to-conversations:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.1);
}

.conversation-info {
    display: flex;
    align-items: center;
}

.conversation-avatar {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    object-fit: cover;
    border: 2px solid #00d4ff;
    margin-right: 12px;
}

.conversation-name {
    color: #ffffff;
    font-weight: 600;
    font-size: 16px;
}

.conversation-rank {
    color: #888;
    font-size: 12px;
    text-transform: uppercase;
}

.messages-container {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.select-conversation {
    text-align: center;
    color: #888;
    font-size: 16px;
    margin-top: 50px;
}

.message-bubble {
    max-width: 70%;
    padding: 12px 16px;
    border-radius: 18px;
    word-wrap: break-word;
    position: relative;
}

.message-bubble.sent {
    background: linear-gradient(135deg, #00d4ff, #0099cc);
    color: white;
    align-self: flex-end;
    margin-left: auto;
}

.message-bubble.sent.optimistic {
    background: linear-gradient(135deg, #00a8cc, #007799);
    opacity: 0.8;
    animation: pulse 1.5s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 0.8; }
    50% { opacity: 0.6; }
}

.message-bubble.received {
    background: #333;
    color: #ffffff;
    align-self: flex-start;
    border: 1px solid #444;
}

.message-time {
    font-size: 10px;
    opacity: 0.7;
    margin-top: 4px;
    cursor: help;
    position: relative;
    display: inline-block;
}

.message-time:hover {
    opacity: 1;
}

.message-time-tooltip {
    visibility: hidden;
    opacity: 0;
    position: absolute;
    bottom: 125%;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0, 0, 0, 0.9);
    color: white;
    text-align: center;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 11px;
    white-space: nowrap;
    z-index: 1000;
    border: 1px solid #444;
    transition: opacity 0.3s, visibility 0.3s;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.message-time-tooltip::after {
    content: "";
    position: absolute;
    top: 100%;
    left: 50%;
    margin-left: -5px;
    border-width: 5px;
    border-style: solid;
    border-color: rgba(0, 0, 0, 0.9) transparent transparent transparent;
}

.message-time:hover .message-time-tooltip {
    visibility: visible;
    opacity: 1;
}

.relative-time {
    font-weight: 500;
    color: #00d4ff;
}

.absolute-time {
    font-weight: normal;
}

.timezone-indicator {
    font-size: 9px;
    opacity: 0.5;
    margin-left: 2px;
}

.message-bubble.new-message {
    animation: messageSlideIn 0.5s ease-out;
}

@keyframes messageSlideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.message-input-area {
    padding: 20px;
    border-top: 1px solid #444;
    background: rgba(255, 255, 255, 0.02);
}

.message-input-container {
    display: flex;
    gap: 10px;
    align-items: flex-end;
}

#message-input {
    flex: 1;
    padding: 12px 15px;
    background: #333;
    border: 1px solid #555;
    border-radius: 20px;
    color: #ffffff;
    font-size: 14px;
    resize: none;
    max-height: 100px;
    min-height: 40px;
    transition: all 0.3s ease;
}

#message-input:focus {
    outline: none;
    border-color: #00d4ff;
    box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
}

#send-message-btn {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #00d4ff, #0099cc);
    border: none;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

#send-message-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
}

/* New Message Modal */
.new-message-modal {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    z-index: 10;
}

.new-message-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    border-bottom: 1px solid #444;
}

.new-message-header h4 {
    margin: 0;
    color: #ffffff;
    font-size: 20px;
}

.close-new-message {
    background: none;
    border: none;
    color: #cccccc;
    font-size: 24px;
    cursor: pointer;
    padding: 5px;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.close-new-message:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.1);
}

.user-selection {
    padding: 20px;
    height: calc(100% - 80px);
    display: flex;
    flex-direction: column;
}

.search-users {
    margin-bottom: 20px;
}

#user-search {
    width: 100%;
    padding: 12px 15px;
    background: #333;
    border: 1px solid #555;
    border-radius: 8px;
    color: #ffffff;
    font-size: 14px;
}

#user-search:focus {
    outline: none;
    border-color: #00d4ff;
    box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
}

.users-list {
    flex: 1;
    overflow-y: auto;
}

.user-item {
    display: flex;
    align-items: center;
    padding: 12px;
    cursor: pointer;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: all 0.3s ease;
}

.user-item:hover {
    background: rgba(255, 255, 255, 0.05);
}

.user-item .avatar {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    object-fit: cover;
    border: 2px solid #444;
    margin-right: 12px;
}

.user-item .info {
    flex: 1;
}

.user-item .name {
    color: #ffffff;
    font-weight: 600;
    font-size: 14px;
}

.user-item .rank {
    color: #888;
    font-size: 12px;
    text-transform: uppercase;
}

.loading-indicator {
    text-align: center;
    color: #888;
    padding: 40px 20px;
    font-style: italic;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .floating-message-icon {
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        font-size: 20px;
    }
    
    .floating-message-icon.left-positioned {
        bottom: 20px;
        left: 20px;
        right: auto;
    }
    
    .message-modal-container {
        width: 95%;
        height: 90%;
    }
    
    .conversation-list {
        width: 100%;
        display: none;
    }
    
    .conversation-list.mobile-show {
        display: flex;
    }
    
    .message-view.mobile-show {
        display: flex;
    }
    
    .message-view {
        display: none;
    }
    
    .back-to-conversations {
        display: block !important;
    }
}

@media (min-width: 769px) {
    .back-to-conversations {
        display: none !important;
    }
}
</style>

<script>
class FloatingMessageSystem {
    constructor() {
        this.isModalOpen = false;
        this.currentConversation = null;
        this.unreadCount = 0;
        this.conversations = [];
        this.users = [];
        this.updateInterval = null;
        this.isMobile = window.innerWidth <= 768;
        this.lastMessageCount = 0;
        this.isFirstLoad = true;
        this.conversationsLoaded = false;
        this.usersLoaded = false;
        
        this.initEventListeners();
        this.startRealTimeUpdates();
        this.loadInitialData();
    }
    
    initEventListeners() {
        // Floating icon click
        document.getElementById('floating-message-icon').addEventListener('click', () => {
            this.openModal();
        });
        
        // Modal close
        document.getElementById('message-modal-close').addEventListener('click', () => {
            this.closeModal();
        });
        
        // Close modal on overlay click
        document.getElementById('message-modal').addEventListener('click', (e) => {
            if (e.target.id === 'message-modal') {
                this.closeModal();
            }
        });
        
        // New message button
        document.getElementById('new-message-btn').addEventListener('click', () => {
            this.showNewMessageModal();
        });
        
        // Close new message modal
        document.getElementById('close-new-message').addEventListener('click', () => {
            this.hideNewMessageModal();
        });
        
        // Back to conversations (mobile)
        document.getElementById('back-to-conversations').addEventListener('click', () => {
            this.showConversationList();
        });
        
        // Send message
        document.getElementById('send-message-btn').addEventListener('click', () => {
            this.sendMessage();
        });
        
        // Send message on Enter
        document.getElementById('message-input').addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.sendMessage();
            }
        });
        
        // User search
        document.getElementById('user-search').addEventListener('input', (e) => {
            this.filterUsers(e.target.value);
        });
        
        // Auto-resize textarea
        document.getElementById('message-input').addEventListener('input', (e) => {
            e.target.style.height = 'auto';
            e.target.style.height = Math.min(e.target.scrollHeight, 100) + 'px';
        });
        
        // Window resize
        window.addEventListener('resize', () => {
            const wasMobile = this.isMobile;
            this.isMobile = window.innerWidth <= 768;
            if (wasMobile !== this.isMobile && this.isModalOpen) {
                this.adjustMobileLayout();
            }
        });
    }
    
    async loadInitialData() {
        // Load critical data immediately
        await this.updateUnreadCount();
        await this.loadUsers();
        
        // Preload conversations in background for instant modal opening
        this.preloadConversations();
    }
    
    async preloadConversations() {
        try {
            const response = await fetch('api/get_messages.php');
            const data = await response.json();
            if (data.success) {
                this.conversations = data.messages;
                this.conversationsLoaded = true;
            }
        } catch (error) {
            console.error('Error preloading conversations:', error);
            this.conversationsLoaded = false;
        }
    }
    
    startRealTimeUpdates() {
        // Update unread count every 5 seconds
        this.updateInterval = setInterval(async () => {
            // Always update unread count and floating icon badge
            await this.updateUnreadCount();
            
            // Update modal content only if modal is open
            if (this.isModalOpen) {
                if (this.currentConversation) {
                    // If we're in a conversation, update the messages in real-time
                    await this.loadMessages(this.currentConversation, false); // false = don't scroll to bottom unless new message
                } else {
                    // If we're in the conversation list, update the list for blue highlights and notifications
                    await this.refreshConversationList();
                }
                
                // Update relative times in the current view
                this.updateRelativeTimes();
            } else {
                // Even when modal is closed, cache conversation data for when it opens
                try {
                    const response = await fetch('api/get_messages.php');
                    const data = await response.json();
                    if (data.success) {
                        this.conversations = data.messages;
                    }
                } catch (error) {
                    console.error('Error caching conversations:', error);
                }
            }
        }, 5000); // 5 seconds for real-time feel
        
        // Update relative times every 30 seconds for more accurate "ago" times
        this.timeUpdateInterval = setInterval(() => {
            if (this.isModalOpen && this.currentConversation) {
                this.updateRelativeTimes();
            }
        }, 30000);
    }
    
    async refreshConversationList() {
        try {
            // Fetch fresh conversation data
            const response = await fetch('api/get_messages.php');
            const data = await response.json();
            if (data.success) {
                // Update cached conversations
                this.conversations = data.messages;
                this.conversationsLoaded = true;
                
                // Display the updated conversations
                await this.displayConversations(data.messages);
            }
        } catch (error) {
            console.error('Error refreshing conversation list:', error);
        }
    }
    
    async updateUnreadCount() {
        try {
            const response = await fetch('api/get_unread_count.php');
            const data = await response.json();
            if (data.success) {
                this.unreadCount = data.unread_count;
                this.updateNotificationBadge();
            }
        } catch (error) {
            console.error('Error updating unread count:', error);
        }
    }
    
    updateNotificationBadge() {
        const badge = document.getElementById('message-notification-badge');
        if (this.unreadCount > 0) {
            badge.textContent = this.unreadCount > 99 ? '99+' : this.unreadCount;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    }
    
    async openModal() {
        this.isModalOpen = true;
        // Show modal immediately - no waiting for data
        document.getElementById('message-modal').style.display = 'block';
        document.body.style.overflow = 'hidden';
        
        // Display cached conversations instantly if available
        if (this.conversationsLoaded && this.conversations) {
            await this.displayConversations(this.conversations);
        } else {
            // Show loading state and load fresh data
            this.showConversationLoading();
            await this.loadConversations();
        }
        
        this.adjustMobileLayout();
    }
    
    showConversationLoading() {
        const conversationsContainer = document.getElementById('conversations');
        if (conversationsContainer) {
            conversationsContainer.innerHTML = `
                <div class="loading-indicator">
                    <i class="fas fa-spinner fa-spin"></i> Loading conversations...
                </div>
            `;
        }
    }
    
    closeModal() {
        this.isModalOpen = false;
        document.getElementById('message-modal').style.display = 'none';
        document.body.style.overflow = 'auto';
        this.hideNewMessageModal();
        this.currentConversation = null;
        
        // Clear intervals when modal is closed
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
        }
        if (this.timeUpdateInterval) {
            clearInterval(this.timeUpdateInterval);
            this.timeUpdateInterval = null;
        }
        
        // Restart basic updates
        this.startRealTimeUpdates();
    }
    
    updateRelativeTimes() {
        const messageBubbles = document.querySelectorAll('.message-bubble');
        messageBubbles.forEach(bubble => {
            const messageId = bubble.dataset.messageId;
            if (!messageId) return; // Skip optimistic messages
            
            // Find the message data from our cached messages
            // This is a simplified approach - in a full implementation, 
            // you'd want to store the original timestamp on the element
            const timeElement = bubble.querySelector('.message-time');
            if (timeElement && timeElement.classList.contains('relative-time')) {
                // For now, we'll let the next full refresh handle this
                // to avoid complexity of storing timestamps in DOM
                return;
            }
        });
    }
    
    adjustMobileLayout() {
        const conversationList = document.querySelector('.conversation-list');
        const messageView = document.querySelector('.message-view');
        
        if (this.isMobile) {
            if (this.currentConversation) {
                conversationList.classList.remove('mobile-show');
                messageView.classList.add('mobile-show');
            } else {
                conversationList.classList.add('mobile-show');
                messageView.classList.remove('mobile-show');
            }
        } else {
            conversationList.classList.remove('mobile-show');
            messageView.classList.remove('mobile-show');
        }
    }
    
    async showConversationList() {
        this.currentConversation = null;
        document.getElementById('message-header').style.display = 'none';
        document.getElementById('message-input-area').style.display = 'none';
        document.getElementById('messages-container').innerHTML = '<div class="select-conversation">Select a conversation to start messaging</div>';
        
        // Refresh the conversation list to update notifications
        await this.refreshConversationList();
        
        this.adjustMobileLayout();
    }
    
    async loadConversations() {
        try {
            const response = await fetch('api/get_messages.php');
            const data = await response.json();
            if (data.success) {
                this.conversations = data.messages;
                this.conversationsLoaded = true;
                await this.displayConversations(data.messages);
            }
        } catch (error) {
            console.error('Error loading conversations:', error);
        }
    }
    
    async displayConversations(messages) {
        const conversationsContainer = document.getElementById('conversations');
        
        if (messages.length === 0) {
            conversationsContainer.innerHTML = '<div class="loading-indicator">No conversations yet</div>';
            return;
        }
        
        // Group messages by conversation partner
        const conversationMap = new Map();
        messages.forEach(msg => {
            const partnerId = msg.conversation_partner_id;
            if (!conversationMap.has(partnerId) || new Date(msg.sent_at) > new Date(conversationMap.get(partnerId).sent_at)) {
                conversationMap.set(partnerId, msg);
            }
        });
        
        // Get unread counts for each conversation
        const conversationItems = [];
        for (const msg of conversationMap.values()) {
            try {
                const response = await fetch(`api/get_messages.php?with=${msg.conversation_partner_id}`);
                const data = await response.json();
                const unreadCount = data.success ? 
                    data.messages.filter(m => !m.is_read && m.sender_id == msg.conversation_partner_id).length : 0;
                
                const hasUnread = unreadCount > 0;
                const unreadClass = hasUnread ? 'unread' : '';
                
                conversationItems.push(`
                    <div class="conversation-item ${unreadClass}" data-user-id="${msg.conversation_partner_id}">
                        <img src="../images/profile_picture/${msg.conversation_partner_picture || 'trigger_pp.png'}" 
                             alt="${msg.conversation_partner_name}" class="avatar">
                        <div class="info">
                            <div class="name">${msg.conversation_partner_name}</div>
                            <div class="last-message">${msg.message_text}</div>
                        </div>
                        ${hasUnread ? `<div class="unread-badge">${unreadCount}</div>` : ''}
                    </div>
                `);
            } catch (error) {
                // Fallback if API fails
                conversationItems.push(`
                    <div class="conversation-item" data-user-id="${msg.conversation_partner_id}">
                        <img src="../images/profile_picture/${msg.conversation_partner_picture || 'trigger_pp.png'}" 
                             alt="${msg.conversation_partner_name}" class="avatar">
                        <div class="info">
                            <div class="name">${msg.conversation_partner_name}</div>
                            <div class="last-message">${msg.message_text}</div>
                        </div>
                    </div>
                `);
            }
        }
        
        conversationsContainer.innerHTML = conversationItems.join('');
        
        // Add click listeners
        conversationsContainer.querySelectorAll('.conversation-item').forEach(item => {
            item.addEventListener('click', () => {
                const userId = item.dataset.userId;
                this.openConversation(userId);
            });
        });
    }
    
    async openConversation(userId) {
        this.currentConversation = userId;
        this.isFirstLoad = true; // Reset for new conversation
        this.lastMessageCount = 0;
        
        // Find user info
        const user = this.users.find(u => u.id == userId);
        if (user) {
            document.getElementById('conversation-avatar').src = `../images/profile_picture/${user.profile_picture || 'trigger_pp.png'}`;
            document.getElementById('conversation-name').textContent = user.name;
            document.getElementById('conversation-rank').textContent = user.rank;
        }
        
        document.getElementById('message-header').style.display = 'flex';
        document.getElementById('message-input-area').style.display = 'block';
        
        await this.loadMessages(userId);
        
        // Immediately update unread count and conversation list to remove notifications
        await this.updateUnreadCount();
        
        this.adjustMobileLayout();
    }
    
    async loadMessages(userId, autoScroll = true, fromSend = false) {
        try {
            const response = await fetch(`api/get_messages.php?with=${userId}`);
            const data = await response.json();
            if (data.success) {
                const container = document.getElementById('messages-container');
                const wasScrolledToBottom = this.isScrolledToBottom(container);
                const previousMessageCount = container.querySelectorAll('.message-bubble').length;
                
                // Check for new messages from OTHER users (not sent by current user)
                // Only show notification if this is NOT from sending a message and we have new messages
                const hasNewMessages = data.messages.length > this.lastMessageCount && !this.isFirstLoad;
                if (hasNewMessages && this.isModalOpen && this.currentConversation == userId && !fromSend) {
                    // Only show notification for messages received from others, not sent by current user
                    const newMessages = data.messages.slice(this.lastMessageCount);
                    const hasNewReceivedMessages = newMessages.some(msg => msg.sender_id != getCurrentUserId());
                    if (hasNewReceivedMessages) {
                        this.showNewMessageNotification();
                    }
                }
                
                this.displayMessages(data.messages);
                this.lastMessageCount = data.messages.length;
                this.isFirstLoad = false;
                
                // Only scroll to bottom if user was already at bottom or if it's a new load/send
                if (autoScroll || wasScrolledToBottom || hasNewMessages) {
                    container.scrollTop = container.scrollHeight;
                }
                
                // Mark messages as read
                const unreadMessages = data.messages.filter(msg => !msg.is_read && msg.receiver_id == getCurrentUserId()).map(msg => msg.id);
                if (unreadMessages.length > 0) {
                    this.markMessagesAsRead(unreadMessages);
                }
            }
        } catch (error) {
            console.error('Error loading messages:', error);
        }
    }
    
    showMessageSentNotification() {
        // Create a subtle notification for sent messages
        const notification = document.createElement('div');
        notification.className = 'message-sent-notification';
        notification.textContent = 'Message sent';
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #00c851, #007e33);
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(0, 200, 81, 0.3);
            z-index: 10000;
            animation: slideInRight 0.3s ease-out;
        `;
        
        document.body.appendChild(notification);
        
        // Auto-hide after 2 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = 'slideOutRight 0.3s ease-out forwards';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }
        }, 2000);
    }

    showNewMessageNotification() {
        // Create a subtle notification
        const notification = document.createElement('div');
        notification.className = 'new-message-notification';
        notification.textContent = 'New message received';
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #00d4ff, #0099cc);
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
            z-index: 3000;
            opacity: 0;
            transform: translateY(-20px);
            transition: all 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateY(0)';
        }, 100);
        
        // Animate out and remove
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
    
    isScrolledToBottom(element) {
        return Math.abs(element.scrollHeight - element.clientHeight - element.scrollTop) < 5;
    }
    
    displayMessages(messages) {
        const container = document.getElementById('messages-container');
        
        if (messages.length === 0) {
            container.innerHTML = '<div class="loading-indicator">No messages yet. Start the conversation!</div>';
            return;
        }
        
        // Store current message IDs to detect new messages
        const currentMessageIds = Array.from(container.querySelectorAll('.message-bubble')).map(bubble => bubble.dataset.messageId);
        
        const messageItems = messages.reverse().map(msg => {
            const isSent = msg.sender_id == getCurrentUserId();
            const timeData = this.formatSmartTime(msg.sent_at);
            const isNewMessage = !currentMessageIds.includes(msg.id.toString());
            const timeClass = timeData.display.includes('ago') || timeData.display === 'just now' ? 'relative-time' : 'absolute-time';
            
            return `
                <div class="message-bubble ${isSent ? 'sent' : 'received'} ${isNewMessage ? 'new-message' : ''}" data-message-id="${msg.id}">
                    <div class="message-text">${this.escapeHtml(msg.message_text)}</div>
                    <div class="message-time ${timeClass}">
                        ${timeData.display}
                        <div class="message-time-tooltip">${timeData.tooltip}</div>
                    </div>
                </div>
            `;
        }).join('');
        
        container.innerHTML = messageItems;
        
        // Add animation for new messages
        setTimeout(() => {
            container.querySelectorAll('.new-message').forEach(bubble => {
                bubble.classList.remove('new-message');
            });
        }, 1000);
    }
    
    formatSmartTime(timestamp) {
        // Parse the timestamp (from Hong Kong server)
        const serverTime = new Date(timestamp);
        
        // Get user's local timezone
        const userTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
        
        // Convert to user's local time
        const localTime = new Date(serverTime.toLocaleString("en-US", {timeZone: userTimezone}));
        const now = new Date();
        
        // Calculate time difference in milliseconds
        const diffMs = now - localTime;
        const diffMinutes = Math.floor(diffMs / (1000 * 60));
        const diffHours = Math.floor(diffMs / (1000 * 60 * 60));
        const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
        
        let displayTime;
        let tooltipTime;
        
        // Generate relative time display
        if (diffMs < 60000) { // Less than 1 minute
            displayTime = 'just now';
        } else if (diffMinutes < 60) { // Less than 1 hour
            displayTime = `${diffMinutes}m ago`;
        } else if (diffHours < 24) { // Less than 24 hours
            displayTime = `${diffHours}h ago`;
        } else if (diffDays < 7) { // Less than 7 days
            displayTime = `${diffDays}d ago`;
        } else {
            // Show local time for older messages
            displayTime = localTime.toLocaleDateString([], {
                month: 'short', 
                day: 'numeric'
            }) + ' ' + localTime.toLocaleTimeString([], {
                hour: '2-digit', 
                minute: '2-digit'
            });
        }
        
        // Generate detailed tooltip
        const userTz = Intl.DateTimeFormat().resolvedOptions().timeZone;
        const userTzShort = this.getTimezoneShort(userTz);
        
        tooltipTime = localTime.toLocaleString([], {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        }) + ` (${userTzShort})`;
        
        return {
            display: displayTime,
            tooltip: tooltipTime,
            timestamp: localTime.getTime()
        };
    }
    
    getTimezoneShort(timezone) {
        // Get timezone abbreviation
        const shortNames = {
            'Asia/Hong_Kong': 'HKT',
            'Asia/Bangkok': 'ICT', 
            'Asia/Jakarta': 'WIB',
            'Asia/Singapore': 'SGT',
            'Asia/Manila': 'PHT',
            'Asia/Kuala_Lumpur': 'MYT',
            'Asia/Tokyo': 'JST',
            'Asia/Seoul': 'KST',
            'America/New_York': 'EST/EDT',
            'America/Los_Angeles': 'PST/PDT',
            'Europe/London': 'GMT/BST',
            'Europe/Berlin': 'CET/CEST'
        };
        
        return shortNames[timezone] || timezone.split('/').pop().replace('_', ' ');
    }
    
    formatCurrentTimeForDisplay() {
        const now = new Date();
        return now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    }
    
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    async sendMessage() {
        const input = document.getElementById('message-input');
        const sendButton = document.getElementById('send-message-btn');
        const messageText = input.value.trim();
        
        if (!messageText || !this.currentConversation) return;
        
        // Immediate UI feedback - clear input and disable send button
        const originalText = messageText;
        input.value = '';
        input.style.height = 'auto';
        if (sendButton) {
            sendButton.disabled = true;
            sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        }
        
        // Optimistic UI update - add message immediately
        this.addOptimisticMessage(originalText);
        
        try {
            // Send message to server
            const response = await fetch('api/send_message.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    receiver_id: this.currentConversation,
                    message_text: originalText
                })
            });
            
            const data = await response.json();
            if (data.success) {
                // Show success notification
                this.showMessageSentNotification();
                // Real-time updates will handle refreshing the conversation
            } else {
                // Revert optimistic update on failure
                this.revertOptimisticMessage();
                input.value = originalText; // Restore message text
                alert('Failed to send message: ' + data.message);
            }
        } catch (error) {
            // Revert optimistic update on error
            this.revertOptimisticMessage();
            input.value = originalText; // Restore message text
            console.error('Error sending message:', error);
            alert('Failed to send message');
        } finally {
            // Re-enable send button
            if (sendButton) {
                sendButton.disabled = false;
                sendButton.innerHTML = '<i class="fas fa-paper-plane"></i>';
            }
        }
    }
    
    addOptimisticMessage(messageText) {
        const container = document.getElementById('messages-container');
        if (!container) return;
        
        const time = this.formatCurrentTimeForDisplay();
        const now = new Date();
        const tooltipTime = now.toLocaleString([], {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        }) + ` (${this.getTimezoneShort(Intl.DateTimeFormat().resolvedOptions().timeZone)})`;
        
        const messageHtml = `
            <div class="message-bubble sent optimistic" data-optimistic="true">
                <div class="message-text">${this.escapeHtml(messageText)}</div>
                <div class="message-time relative-time">
                    ${time} <i class="fas fa-clock" style="opacity: 0.5; margin-left: 4px;"></i>
                    <div class="message-time-tooltip">${tooltipTime} (Sending...)</div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', messageHtml);
        container.scrollTop = container.scrollHeight;
    }
    
    revertOptimisticMessage() {
        const container = document.getElementById('messages-container');
        if (!container) return;
        
        const optimisticMessages = container.querySelectorAll('.message-bubble[data-optimistic="true"]');
        optimisticMessages.forEach(msg => msg.remove());
    }
    
    async markMessagesAsRead(messageIds) {
        try {
            await fetch('api/mark_read.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    message_ids: messageIds
                })
            });
            this.updateUnreadCount();
            // Refresh conversation list to remove blue highlights/badges
            await this.loadConversations();
        } catch (error) {
            console.error('Error marking messages as read:', error);
        }
    }
    
    async loadUsers() {
        try {
            // If users are already cached, use them
            if (this.usersLoaded && this.users.length > 0) {
                this.displayUsers(this.users);
                return;
            }
            
            const response = await fetch('api/get_users.php');
            const data = await response.json();
            if (data.success) {
                this.users = data.users;
                this.usersLoaded = true;
                this.displayUsers(this.users);
            }
        } catch (error) {
            console.error('Error loading users:', error);
        }
    }
    
    displayUsers(users) {
        const container = document.getElementById('users-list');
        
        const userItems = users.map(user => `
            <div class="user-item" data-user-id="${user.id}">
                <img src="../images/profile_picture/${user.profile_picture || 'trigger_pp.png'}" 
                     alt="${user.name}" class="avatar">
                <div class="info">
                    <div class="name">${user.name}</div>
                    <div class="rank">${user.rank}</div>
                </div>
            </div>
        `).join('');
        
        container.innerHTML = userItems;
        
        // Add click listeners
        container.querySelectorAll('.user-item').forEach(item => {
            item.addEventListener('click', () => {
                const userId = item.dataset.userId;
                this.hideNewMessageModal();
                this.openConversation(userId);
            });
        });
    }
    
    filterUsers(searchTerm) {
        const filteredUsers = this.users.filter(user => 
            user.name.toLowerCase().includes(searchTerm.toLowerCase())
        );
        this.displayUsers(filteredUsers);
    }
    
    showNewMessageModal() {
        document.getElementById('new-message-modal').style.display = 'block';
        document.getElementById('user-search').value = '';
        
        // If users are cached, display them immediately, otherwise load them
        if (this.usersLoaded && this.users.length > 0) {
            this.displayUsers(this.users);
        } else {
            this.loadUsers();
        }
    }
    
    hideNewMessageModal() {
        document.getElementById('new-message-modal').style.display = 'none';
    }
}

// Helper function to get current user ID (you'll need to implement this)
function getCurrentUserId() {
    // This should return the current user's ID from PHP session
    return <?php echo getCurrentUserId(); ?>;
}

// Initialize the floating message system when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Position adjustment for awardees, member list, view warnings, and view matches pages
    const currentPath = window.location.pathname.split('/').pop();
    const floatingIcon = document.getElementById('floating-message-icon');
    if ((currentPath === 'awardees.php' || currentPath === 'member_list.php' || currentPath === 'view_warnings.php' || currentPath === 'view_matches.php') && floatingIcon) {
        floatingIcon.classList.add('left-positioned');
    }
    
    new FloatingMessageSystem();
});
</script>
