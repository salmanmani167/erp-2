#!/bin/bash

# API Test Script for Leads Endpoint
# 
# Usage: ./test_leads_api.sh
# 
# Before running:
# 1. Update the API_URL with your domain
# 2. Update the API_HASH with your configured hash
# 3. Make this file executable: chmod +x test_leads_api.sh

# Configuration
API_URL="https://your-domain.com/api/leads/create"
API_HASH="your-configured-hash-value"

# Test data
JSON_DATA='{
    "name": "Test User",
    "company": "Test Company",
    "title": "API Test Lead",
    "phonenumber": "+1234567890",
    "email": "test@example.com",
    "city": "Test City",
    "state": "Test State",
    "country": 1,
    "description": "This is a test lead created via API",
    "status": 1,
    "hash": "'$API_HASH'"
}'

echo "========================================="
echo "Testing Leads API Endpoint"
echo "========================================="
echo ""
echo "URL: $API_URL"
echo "Request Data:"
echo "$JSON_DATA" | jq '.'
echo ""
echo "Sending request..."
echo ""

# Send the request
RESPONSE=$(curl -s -w "\n%{http_code}" -X POST "$API_URL" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d "$JSON_DATA")

# Extract status code (last line)
HTTP_CODE=$(echo "$RESPONSE" | tail -n1)

# Extract body (everything except last line)
BODY=$(echo "$RESPONSE" | sed '$d')

echo "========================================="
echo "Response"
echo "========================================="
echo "HTTP Status Code: $HTTP_CODE"
echo ""
echo "Response Body:"
echo "$BODY" | jq '.'
echo ""

# Check if successful
if [ "$HTTP_CODE" -eq 201 ]; then
    echo "✓ SUCCESS: Lead created successfully!"
elif [ "$HTTP_CODE" -eq 422 ]; then
    echo "✗ VALIDATION ERROR: Please check the request data"
elif [ "$HTTP_CODE" -eq 401 ]; then
    echo "✗ AUTHENTICATION ERROR: Invalid hash"
else
    echo "✗ ERROR: Request failed with status code $HTTP_CODE"
fi

echo ""
echo "========================================="
