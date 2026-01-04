// Comments API handling
const CommentsAPI = {
    // Get comments for a specific page
    getComments: async function(pageId) {
        try {
            const response = await fetch(`/api/comments.php?page=${pageId}`);
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching comments:', error);
            return { success: false, message: 'Error fetching comments' };
        }
    },

    // Submit a new comment
    submitComment: async function(content, pageId) {
        try {
            const response = await fetch('/api/comments.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ content, page_id: pageId })
            });
            return await response.json();
        } catch (error) {
            console.error('Error submitting comment:', error);
            return { success: false, message: 'Error submitting comment' };
        }
    },

    // Approve a comment (admin only)
    approveComment: async function(commentId) {
        try {
            const response = await fetch('/api/comments.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: commentId, action: 'approve' })
            });
            return await response.json();
        } catch (error) {
            console.error('Error approving comment:', error);
            return { success: false, message: 'Error approving comment' };
        }
    },

    // Reject a comment (admin only)
    rejectComment: async function(commentId) {
        try {
            const response = await fetch('/api/comments.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: commentId, action: 'reject' })
            });
            return await response.json();
        } catch (error) {
            console.error('Error rejecting comment:', error);
            return { success: false, message: 'Error rejecting comment' };
        }
    },

    // Delete a comment (admin only)
    deleteComment: async function(commentId) {
        try {
            const response = await fetch('/api/comments.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: commentId })
            });
            return await response.json();
        } catch (error) {
            console.error('Error deleting comment:', error);
            return { success: false, message: 'Error deleting comment' };
        }
    }
};

// UI handling
const CommentsUI = {
    // Render comments list
    renderComments: function(comments) {
        const commentsList = document.querySelector('.comments-list');
        if (!commentsList) return;

        if (!comments || comments.length === 0) {
            commentsList.innerHTML = '<p>No comments yet. Be the first to comment!</p>';
            return;
        }

        commentsList.innerHTML = comments.map(comment => `
            <div class="comment" data-id="${comment.id}">
                <div class="comment-header">
                    <span class="comment-author">${comment.username}</span>
                    <span class="comment-date">${new Date(comment.created_at).toLocaleDateString()}</span>
                </div>
                <div class="comment-content">${comment.content}</div>
                ${this.isAdmin ? `
                    <div class="comment-actions">
                        <button onclick="CommentsUI.approveComment(${comment.id})">Approve</button>
                        <button onclick="CommentsUI.rejectComment(${comment.id})">Reject</button>
                        <button onclick="CommentsUI.deleteComment(${comment.id})">Delete</button>
                    </div>
                ` : ''}
            </div>
        `).join('');
    },

    // Handle comment submission
    handleSubmit: async function(event) {
        event.preventDefault();
        const form = event.target;
        const content = form.querySelector('textarea[name="comment"]').value;
        const pageId = document.body.dataset.pageId || 'index';

        const result = await CommentsAPI.submitComment(content, pageId);
        
        if (result.success) {
            form.reset();
            this.showMessage(result.message, 'success');
            this.loadComments();
        } else {
            this.showMessage(result.message, 'error');
        }
    },

    // Show message
    showMessage: function(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}`;
        messageDiv.textContent = message;
        
        const commentsSection = document.querySelector('.comments-section');
        commentsSection.insertBefore(messageDiv, commentsSection.firstChild);
        
        setTimeout(() => messageDiv.remove(), 5000);
    },

    // Load comments
    loadComments: async function() {
        const pageId = document.body.dataset.pageId || 'index';
        const result = await CommentsAPI.getComments(pageId);
        
        if (result.success) {
            this.renderComments(result.data);
        } else {
            this.showMessage(result.message, 'error');
        }
    },

    // Admin actions
    approveComment: async function(commentId) {
        const result = await CommentsAPI.approveComment(commentId);
        this.showMessage(result.message, result.success ? 'success' : 'error');
        if (result.success) this.loadComments();
    },

    rejectComment: async function(commentId) {
        const result = await CommentsAPI.rejectComment(commentId);
        this.showMessage(result.message, result.success ? 'success' : 'error');
        if (result.success) this.loadComments();
    },

    deleteComment: async function(commentId) {
        if (!confirm('Are you sure you want to delete this comment?')) return;
        
        const result = await CommentsAPI.deleteComment(commentId);
        this.showMessage(result.message, result.success ? 'success' : 'error');
        if (result.success) this.loadComments();
    },

    // Initialize
    init: function() {
        const form = document.querySelector('.comment-form');
        if (form) {
            form.addEventListener('submit', this.handleSubmit.bind(this));
        }
        
        this.loadComments();
    }
};

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => CommentsUI.init()); 