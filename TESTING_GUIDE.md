# 🧪 Testing Guide - WhatsApp Integration

## 📋 Checklist Testing

### ✅ Node.js Service Testing

#### 1. **Service Startup**
```bash
# Test service startup
npm start

# Expected output:
# WhatsApp Web.js service running on port 3001
# Health check: http://localhost:3001/health
# QR Code endpoint: http://localhost:3001/get-qr
# Status endpoint: http://localhost:3001/status
```

#### 2. **Health Check**
```bash
curl http://localhost:3001/health

# Expected response:
# {
#   "success": true,
#   "status": "running",
#   "whatsapp_status": "not_connected",
#   "timestamp": "2024-01-15T10:30:00.000Z"
# }
```

#### 3. **Status Check**
```bash
curl http://localhost:3001/status

# Expected response:
# {
#   "success": true,
#   "status": "not_connected",
#   "qrCode": null,
#   "sessionData": null,
#   "timestamp": "2024-01-15T10:30:00.000Z"
# }
```

#### 4. **QR Code Generation**
```bash
curl http://localhost:3001/get-qr

# Expected response:
# {
#   "success": true,
#   "qrCode": "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAA...",
#   "status": "pending",
#   "timestamp": "2024-01-15T10:30:00.000Z"
# }
```

### ✅ Laravel Integration Testing

#### 1. **Route Testing**
```bash
# Check if routes are registered
php artisan route:list | grep whatsapp

# Expected output:
# GET|HEAD  superadmin/whatsapp
# POST      superadmin/whatsapp/generate-qr
# POST      superadmin/whatsapp/disconnect
# GET|HEAD  superadmin/whatsapp/status
# POST      superadmin/whatsapp/send-test
# GET|HEAD  superadmin/whatsapp/health
```

#### 2. **Controller Testing**
```bash
# Test controller methods
php artisan tinker

# Test health check
>>> app(App\Http\Controllers\SuperAdmin\WhatsAppController::class)->healthCheck()

# Expected response:
# Illuminate\Http\JsonResponse {#1234
#   +"data": "{"success":true,"service_status":"running","whatsapp_status":"not_connected","timestamp":"2024-01-15T10:30:00.000Z"}"
# }
```

#### 3. **Configuration Testing**
```bash
# Check configuration
php artisan config:show whatsapp

# Expected output:
# service_url: "http://localhost:3001"
# timeout: 30
# retry_attempts: 3
# ...
```

### ✅ Frontend Testing

#### 1. **Page Access**
- Login sebagai admin
- Navigate to `/superadmin/whatsapp`
- Verify page loads without errors

#### 2. **Button Functionality**
- **Generate QR Code**: Click and verify QR appears
- **Disconnect**: Click and verify status changes
- **Refresh Status**: Click and verify status updates
- **Health Check**: Click and verify service status

#### 3. **Status Monitoring**
- Verify status updates every 5 seconds
- Check status badges change color correctly
- Verify QR Code disappears when connected

#### 4. **Test Message**
- Connect WhatsApp first
- Enter test number (format: 6281234567890)
- Send test message
- Verify message sent successfully

## 🔍 Manual Testing Scenarios

### Scenario 1: Complete Connection Flow
1. Start Node.js service
2. Access Laravel WhatsApp panel
3. Click "Generate QR Code"
4. Scan QR with WhatsApp mobile
5. Verify status changes to "Connected"
6. Verify QR Code disappears
7. Verify popup alert appears

### Scenario 2: Disconnect Flow
1. Ensure WhatsApp is connected
2. Click "Disconnect" button
3. Confirm disconnection
4. Verify status changes to "Not Connected"
5. Verify QR section is hidden

### Scenario 3: Error Handling
1. Stop Node.js service
2. Try to generate QR Code
3. Verify error message appears
4. Start service again
5. Verify functionality resumes

### Scenario 4: Test Message
1. Connect WhatsApp
2. Enter valid number
3. Send test message
4. Verify success message
5. Check WhatsApp mobile for message

## 🐛 Common Issues and Solutions

### Issue 1: Service Won't Start
**Symptoms**: Node.js service fails to start
**Solutions**:
```bash
# Check Node.js version
node --version

# Install dependencies
npm install

# Check port availability
netstat -an | grep 3001

# Run with debug
DEBUG=whatsapp-web.js* npm start
```

### Issue 2: QR Code Not Appearing
**Symptoms**: QR Code doesn't show in Laravel panel
**Solutions**:
- Check browser console for errors
- Verify CORS settings
- Check Node.js service logs
- Verify API endpoint response

### Issue 3: Status Not Updating
**Symptoms**: Status remains unchanged
**Solutions**:
- Check JavaScript console
- Verify AJAX requests
- Check Laravel logs
- Restart both services

### Issue 4: WhatsApp Won't Connect
**Symptoms**: QR Code scanned but no connection
**Solutions**:
- Restart Node.js service
- Clear session data
- Check WhatsApp mobile app
- Verify internet connection

## 📊 Performance Testing

### Load Testing
```bash
# Test multiple concurrent requests
for i in {1..10}; do
  curl http://localhost:3001/status &
done
wait
```

### Memory Usage
```bash
# Monitor memory usage
ps aux | grep node
```

### Response Time
```bash
# Test response time
time curl http://localhost:3001/status
```

## 🔒 Security Testing

### 1. **CORS Testing**
- Verify only Laravel can access API
- Test cross-origin requests

### 2. **Input Validation**
- Test invalid inputs
- Test SQL injection attempts
- Test XSS attempts

### 3. **Authentication**
- Test without admin login
- Test with different user roles

## 📱 Mobile Testing

### WhatsApp Mobile App
1. Test QR Code scanning
2. Verify connection process
3. Test message receiving
4. Test disconnection

### Responsive Design
1. Test on different screen sizes
2. Test mobile browser
3. Test touch interactions

## 🚀 Production Testing

### 1. **Environment Setup**
```bash
# Set production environment
NODE_ENV=production npm start

# Test with PM2
pm2 start whatsapp-service.js --name whatsapp-service
pm2 status
```

### 2. **Nginx Configuration**
```nginx
# Test proxy configuration
location /whatsapp-api/ {
    proxy_pass http://localhost:3001/;
    proxy_set_header Host $host;
    proxy_set_header X-Real-IP $remote_addr;
}
```

### 3. **SSL Testing**
- Test HTTPS endpoints
- Verify certificate validity
- Test secure connections

## 📈 Monitoring and Logging

### 1. **Service Monitoring**
```bash
# Monitor service health
curl http://localhost:3001/health

# Check logs
tail -f whatsapp-service.log
```

### 2. **Laravel Monitoring**
```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Monitor performance
php artisan horizon:status
```

### 3. **Database Monitoring**
```bash
# Check database connections
php artisan tinker
>>> DB::connection()->getPdo()
```

## ✅ Success Criteria

### Functional Requirements
- ✅ QR Code generation works
- ✅ Status monitoring works
- ✅ Disconnect functionality works
- ✅ Test message sending works
- ✅ Real-time updates work

### Non-Functional Requirements
- ✅ Response time < 2 seconds
- ✅ Service uptime > 99%
- ✅ Error handling works
- ✅ Security measures in place
- ✅ Mobile responsive

### User Experience
- ✅ Intuitive interface
- ✅ Clear status indicators
- ✅ Helpful error messages
- ✅ Smooth animations
- ✅ Easy navigation

---

## 🎯 Final Testing Checklist

- [ ] Node.js service starts successfully
- [ ] Laravel routes are accessible
- [ ] QR Code generation works
- [ ] Status monitoring works
- [ ] Disconnect functionality works
- [ ] Test message sending works
- [ ] Error handling works
- [ ] Mobile responsive design
- [ ] Security measures in place
- [ ] Performance meets requirements

**Testing selesai! Sistem siap untuk production.** 🚀
