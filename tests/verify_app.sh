#!/usr/bin/env bash
set -euo pipefail

BASE_URL="http://localhost:8000/personal/isi-kulkas-chef"
COOKIE_JAR="/tmp/kulkas_test_cookies.txt"
rm -f "$COOKIE_JAR"

pass() { echo "[PASS] $1"; }
fail() { echo "[FAIL] $1"; exit 1; }

assert_http_code() {
    local url="$1"
    local expected="$2"
    local code
    code=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_JAR" -c "$COOKIE_JAR" "$url")
    if [ "$code" = "$expected" ]; then
        pass "HTTP $expected -> $url"
    else
        fail "Expected HTTP $expected, got $code -> $url"
    fi
}

assert_body_no_php_error() {
    local url="$1"
    local label="$2"
    local body
    body=$(curl -s -L -b "$COOKIE_JAR" -c "$COOKIE_JAR" "$url")
    if echo "$body" | grep -qiE "A PHP Error was encountered|A Database Error Occurred|Fatal error:|Parse error:|Severity:"; then
        echo "$body" | head -n 40
        fail "PHP/DB error detected on $label ($url)"
    fi
    pass "Clean render -> $label"
}

echo "=== 1. Exposure & Security Checks ==="
assert_http_code "$BASE_URL/.env" "403"
assert_http_code "$BASE_URL/database/schema.sql" "403"
assert_http_code "$BASE_URL/uploads/bahan/.htaccess" "403"

echo "=== 2. Public & Auth Pages ==="
assert_http_code "$BASE_URL/" "200"
assert_http_code "$BASE_URL/auth/login" "200"
assert_http_code "$BASE_URL/auth/register" "200"

LOGIN_HTML=$(curl -s -c "$COOKIE_JAR" "$BASE_URL/auth/login")
echo "$LOGIN_HTML" | grep -q 'data-toggle-password="inputPassword"' || fail "Missing Show/Hide password toggle on login"
echo "$LOGIN_HTML" | grep -q 'aria-label="Tampilkan password"' || fail "Missing aria-label on password toggle"
CSRF_TOKEN=$(echo "$LOGIN_HTML" | grep -oE 'name="csrf_kulkas_token" value="[^"]+"' | head -n1 | sed -E 's/.*value="([^"]+)"/\1/')
[ -n "$CSRF_TOKEN" ] || fail "CSRF token not found on login page"
pass "Login page has Show/Hide toggle, aria-label, and CSRF token"

echo "=== 3. Login Flow ==="
LOGIN_CODE=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
    -X POST "$BASE_URL/auth/login" \
    -d "csrf_kulkas_token=$CSRF_TOKEN" \
    -d "identity=admin@example.com" \
    -d "password=password")
if [ "$LOGIN_CODE" = "302" ] || [ "$LOGIN_CODE" = "303" ]; then
    pass "Login POST redirected ($LOGIN_CODE)"
else
    fail "Login POST expected 302/303, got $LOGIN_CODE"
fi

DASH_HTML=$(curl -s -b "$COOKIE_JAR" "$BASE_URL/dashboard")
echo "$DASH_HTML" | grep -q "Ringkasan Isi Kulkas" || fail "Dashboard did not render expected title after login"
echo "$DASH_HTML" | grep -q "chartKategori" || fail "Dashboard missing Chart.js canvas"
pass "Dashboard rendered with KPI and Chart.js"

echo "=== 4. Authenticated Module Pages ==="
for route in "kategori" "bahan" "mutasi" "belanja" "resep" "export" "export/excel" "export/pdf" "export/belanja_excel" "export/belanja_pdf"; do
    assert_http_code "$BASE_URL/$route" "200"
    assert_body_no_php_error "$BASE_URL/$route" "$route"
done

echo "=== 5. Atomic Mutasi & Auto Belanja ==="
DASH_CSRF=$(echo "$DASH_HTML" | grep -oE 'name="csrf_kulkas_token" value="[^"]+"' | head -n1 | sed -E 's/.*value="([^"]+)"/\1/')
[ -n "$DASH_CSRF" ] || DASH_CSRF="$CSRF_TOKEN"

MUTASI_CODE=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
    -X POST "$BASE_URL/mutasi/simpan" \
    -d "csrf_kulkas_token=$DASH_CSRF" \
    -d "bahan_id=6" \
    -d "jenis=pakai" \
    -d "jumlah=1" \
    -d "catatan=Uji otomatis verify_app")
if [ "$MUTASI_CODE" = "302" ] || [ "$MUTASI_CODE" = "303" ]; then
    pass "Atomic mutasi pakai POST succeeded ($MUTASI_CODE)"
else
    fail "Mutasi POST failed ($MUTASI_CODE)"
fi

AI_RESP=$(curl -s -b "$COOKIE_JAR" -X POST "$BASE_URL/resep/ai_saran" \
    -H "X-Requested-With: XMLHttpRequest" \
    -d "csrf_kulkas_token=$DASH_CSRF" \
    -d "preferensi=cepat")
echo "$AI_RESP" | grep -q '"configured":false' || fail "AI endpoint did not return expected unconfigured JSON: $AI_RESP"
pass "AI optional hook returns graceful JSON when AI_API_KEY is empty"

echo "=== 6. Logout Enforcement (POST only) ==="
assert_http_code "$BASE_URL/auth/logout" "404"
LOGOUT_CODE=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
    -X POST "$BASE_URL/auth/logout" \
    -d "csrf_kulkas_token=$DASH_CSRF")
if [ "$LOGOUT_CODE" = "302" ] || [ "$LOGOUT_CODE" = "303" ]; then
    pass "Logout POST succeeded ($LOGOUT_CODE) and GET logout rejected (404)"
else
    fail "Logout POST expected 302/303, got $LOGOUT_CODE"
fi

rm -f "$COOKIE_JAR"
echo "ALL TESTS PASSED!"
