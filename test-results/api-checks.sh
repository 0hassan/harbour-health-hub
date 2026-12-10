#!/usr/bin/env bash
# API regression checks for Harbour Health Hub. Run against a freshly seeded DB.
# Usage: bash test-results/api-checks.sh [base_url]
B=${1:-http://localhost:8080/harbour-health-hub}
T=$(date -v+1d +%F 2>/dev/null || date -d tomorrow +%F)
fail=0

check() { # name, expected_code, expected_body_substring, curl args...
  local name=$1 want=$2 grep=$3; shift 3
  local out code body
  out=$(curl -s -w $'\n%{http_code}' "$@"); code=${out##*$'\n'}; body=${out%$'\n'*}
  if [[ $code == "$want" && $body == *"$grep"* && $body != *"Fatal error"* ]]; then
    echo "PASS  $name"
  else
    echo "FAIL  $name  (got $code: ${body:0:160})"; fail=1
  fi
}
post() { curl_args=(-X POST -H 'Content-Type: application/json' -d "$2" "$B/api/$1"); }
long() { printf "%${1}s" | tr ' ' "${2:-A}"; }

check "T03 slots for Yoga tomorrow"        200 '"slots":[{'   "$B/api/slots.php?date=$T&service=Yoga+Class"
check "T10 past date rejected"              400 'today or in the future' "$B/api/slots.php?date=2020-01-01"
check "90-day limit"                        400 '90 days'      "$B/api/slots.php?date=2027-12-01"

post book.php '{"slot_id":1,"first_name":["x"],"last_name":"B","email":"a@b.com","phone":"1"}'
check "F1 book: array first_name → 422"     422 'Invalid value' "${curl_args[@]}"
post book.php '{"slot_id":1,"first_name":"A","last_name":"B","email":["a@b.com"],"phone":"1"}'
check "F1 book: array email → 422"          422 'Invalid value for: email' "${curl_args[@]}"
post contact.php '{"name":["x"],"email":"a@b.com","subject":"s","message":"hello there friend"}'
check "F1 contact: array name → 422"        422 'Invalid value' "${curl_args[@]}"
post contact.php '{"name":"x","email":["a@b.com"],"subject":"s","message":"hello there friend"}'
check "F1 contact: array email → 422"       422 'Invalid value for: email' "${curl_args[@]}"

post book.php '{"slot_id":2,"first_name":"A","last_name":"B","email":"a@b.com","phone":"+61 412 345 678 ext. 1234 (work)"}'
check "F4 book: phone > 20 → 422"           422 'Phone number is too long' "${curl_args[@]}"
post book.php "{\"slot_id\":2,\"first_name\":\"$(long 61)\",\"last_name\":\"B\",\"email\":\"a@b.com\",\"phone\":\"1\"}"
check "F4 book: first name > 60 → 422"      422 'First name is too long' "${curl_args[@]}"
post book.php "{\"slot_id\":2,\"first_name\":\"A\",\"last_name\":\"$(long 61)\",\"email\":\"a@b.com\",\"phone\":\"1\"}"
check "F4 book: last name > 60 → 422"       422 'Last name is too long' "${curl_args[@]}"
post book.php "{\"slot_id\":2,\"first_name\":\"A\",\"last_name\":\"B\",\"email\":\"$(long 115 a)@b.com\",\"phone\":\"1\"}"
check "F4 book: email > 120 → 422"          422 'Email is too long' "${curl_args[@]}"
post contact.php "{\"name\":\"x\",\"email\":\"a@b.com\",\"subject\":\"$(long 201 S)\",\"message\":\"hello there friend\"}"
check "F22 contact: subject > 200 → 422"    422 'Subject is too long' "${curl_args[@]}"
post contact.php "{\"name\":\"$(long 121)\",\"email\":\"a@b.com\",\"subject\":\"s\",\"message\":\"hello there friend\"}"
check "F4 contact: name > 120 → 422"        422 'Name is too long' "${curl_args[@]}"
post contact.php "{\"name\":\"x\",\"email\":\"a@b.com\",\"subject\":\"s\",\"message\":\"$(long 5001 m)\"}"
check "F4 contact: message > 5000 → 422"    422 'Message is too long' "${curl_args[@]}"

post contact.php '{"name":"Liam O'"'"'Brien","email":"l@b.com","subject":"General Enquiry","message":"hello there friend"}'
check "F5 contact: apostrophe not encoded"  200 "Thank you, Liam O'Brien!" "${curl_args[@]}"
post book.php "{\"slot_id\":2,\"first_name\":\"$(long 60)\",\"last_name\":\"O'Neil\",\"email\":\"a@b.com\",\"phone\":\"$(long 20 1)\"}"
check "Boundary: exactly-max lengths book"  200 'HHH-' "${curl_args[@]}"

# Staff login (seed account from schema.sql)
J=$(mktemp); U=admin@harbourhealthhub.com.au
check "Login: dashboard locked when logged out" 302 '' "$B/admin.php"
tok=$(curl -s -c "$J" "$B/login.php" | sed -n 's/.*name="csrf" value="\([a-f0-9]*\)".*/\1/p')
check "Login: missing CSRF token rejected"      200 'session expired' -b "$J" -d "email=$U" --data-urlencode 'password=Admin123!' "$B/login.php"
check "Login: wrong password rejected"          200 'Incorrect email or password' -b "$J" -d "csrf=$tok" -d "email=$U" -d 'password=wrong' "$B/login.php"
check "Login: correct password → dashboard"     302 '' -b "$J" -c "$J" -d "csrf=$tok" -d "email=$U" --data-urlencode 'password=Admin123!' "$B/login.php"
check "Dashboard lists bookings + enquiries"    200 'Contact enquiries (' -b "$J" "$B/admin.php"
check "Dashboard escapes stored text"           200 'Liam O&#039;Brien' -b "$J" "$B/admin.php"
check "Logout"                                  302 '' -b "$J" -c "$J" -d "csrf=$tok" "$B/logout.php"
check "Dashboard locked after logout"           302 '' -b "$J" "$B/admin.php"
rm -f "$J"

exit $fail
