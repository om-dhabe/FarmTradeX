# Design Document

## Overview

The User Profile Completion system implements a mandatory profile verification flow that ensures all new users (traders, buyers, suppliers) complete their profiles before accessing platform features. The system uses a middleware-based approach to intercept requests and redirect incomplete users to a profile completion interface, while maintaining backward compatibility for existing users.

## Architecture

### High-Level Flow
```
Registration → Profile Completion → Admin Approval → Dashboard Access
     ↓              ↓                    ↓              ↓
  User Created → Incomplete Status → Pending Status → Approved Status
```

### Component Architecture
- **ProfileCompletionMiddleware**: Intercepts requests and enforces profile completion
- **ProfileCompletionController**: Handles profile completion workflow
- **AdminProfileController**: Manages admin approval interface
- **NotificationService**: Handles status change notifications
- **ProfileStatusService**: Manages profile status transitions

## Components and Interfaces

### Database Schema Extensions

#### Traders Table Additions
```sql
ALTER TABLE traders ADD COLUMN profile_status ENUM('incomplete', 'pending_approval', 'approved', 'rejected') DEFAULT 'incomplete';
ALTER TABLE traders ADD COLUMN profile_completion_data JSON NULL;
ALTER TABLE traders ADD COLUMN admin_comments TEXT NULL;
ALTER TABLE traders ADD COLUMN profile_completed_at TIMESTAMP NULL;
ALTER TABLE traders ADD COLUMN profile_approved_at TIMESTAMP NULL;
ALTER TABLE traders ADD COLUMN approved_by INT NULL;
```

### Middleware Design

#### ProfileCompletionMiddleware
```php
class ProfileCompletionMiddleware
{
    public function handle($request, Closure $next)
    {
        // Skip for existing users (approved status)
        // Skip for profile completion routes
        // Skip for logout routes
        // Redirect incomplete users to profile completion
        // Allow pending users to view status only
    }
}
```

### Controller Interfaces

#### ProfileCompletionController
- `show()`: Display profile completion form
- `store()`: Save profile data and set pending status
- `status()`: Show approval status page
- `edit()`: Allow editing rejected profiles

#### AdminProfileController
- `index()`: List pending profiles
- `show($id)`: View profile details
- `approve($id)`: Approve profile
- `reject($id)`: Reject with comments

## Data Models

### Profile Status States
1. **incomplete**: User registered but hasn't completed profile
2. **pending_approval**: Profile submitted, waiting for admin review
3. **approved**: Profile approved, full access granted
4. **rejected**: Profile rejected, user can edit and resubmit

### Profile Completion Data Structure
```json
{
  "personal_info": {
    "full_name": "string",
    "phone": "string",
    "address": "object"
  },
  "business_info": {
    "business_name": "string",
    "business_type": "string",
    "registration_number": "string"
  },
  "bank_details": {
    "account_number": "string",
    "bank_name": "string",
    "ifsc_code": "string"
  },
  "documents": {
    "id_proof": "file_path",
    "address_proof": "file_path",
    "business_license": "file_path"
  }
}
```

## Error Handling

### Validation Errors
- Client-side validation for immediate feedback
- Server-side validation with detailed error messages
- File upload validation for document requirements
- Business rule validation (unique registration numbers, etc.)

### System Errors
- Graceful fallback for middleware failures
- Database transaction rollbacks for profile updates
- File upload error handling with cleanup
- Email notification failure handling

### User Experience Errors
- Clear messaging for rejection reasons
- Progress saving during form completion
- Session timeout handling with draft recovery
- Network error handling for form submissions

## Testing Strategy

### Unit Testing
- ProfileCompletionMiddleware logic testing
- Profile status transition validation
- Form validation rule testing
- File upload handling testing

### Integration Testing
- Complete registration to approval workflow
- Admin approval/rejection flow
- Email notification delivery
- Middleware integration with existing routes

### User Acceptance Testing
- New user registration and profile completion
- Admin approval workflow efficiency
- Existing user backward compatibility
- Mobile responsiveness of profile forms

### Performance Testing
- Middleware impact on request processing
- Database query optimization for profile checks
- File upload performance for documents
- Admin interface performance with large user volumes

## Security Considerations

### Data Protection
- Encrypt sensitive profile data in database
- Secure file upload handling with virus scanning
- Input sanitization for all profile fields
- CSRF protection for all forms

### Access Control
- Role-based access for admin functions
- Profile data access restricted to owner and admins
- Audit logging for admin approval actions
- Rate limiting for profile submission attempts

### File Security
- Whitelist allowed file types for documents
- File size limitations to prevent abuse
- Secure file storage with access controls
- Automatic cleanup of rejected profile documents

## Migration Strategy

### Existing User Handling
1. Mark all existing users as 'approved' status
2. Set profile_completed_at to their registration date
3. Populate basic profile data from existing user fields
4. Ensure no disruption to current workflows

### Rollback Plan
- Database migration rollback scripts
- Feature flag to disable profile completion requirement
- Emergency bypass mechanism for critical users
- Data backup before migration execution

## Performance Optimization

### Database Optimization
- Index on profile_status column for fast filtering
- Efficient JSON queries for profile completion data
- Connection pooling for high-traffic scenarios
- Query caching for frequently accessed profile data

### Caching Strategy
- Cache user profile status to reduce database hits
- Redis caching for admin approval statistics
- File upload progress caching for large documents
- Session-based caching for form draft data

### Monitoring and Metrics
- Profile completion rate tracking
- Admin approval time metrics
- Middleware performance monitoring
- User drop-off analysis at each completion step