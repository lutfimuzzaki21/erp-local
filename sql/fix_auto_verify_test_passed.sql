-- ============================================
-- Fix auto-verify test_passed for existing records
-- ============================================

-- Update existing woo_auto_verify records to have test_passed = 1
-- Auto-verify doesn't need testing, it should always be marked as passed
UPDATE sync_settings 
SET test_passed = 1, 
    updated_at = NOW()
WHERE feature_name = 'woo_auto_verify' 
  AND test_passed = 0;

-- Verify the update
SELECT id, feature_name, is_active, test_passed, auto_verify_time, branch_id 
FROM sync_settings 
WHERE feature_name = 'woo_auto_verify';
