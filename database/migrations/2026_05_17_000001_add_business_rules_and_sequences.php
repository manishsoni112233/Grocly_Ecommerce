<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Migration to add business rules, sequences, and triggers for the database
return new class extends Migration
{
    public function up(): void
    {
        // 1. Schema modifications (column already exists, just add constraints)
        try {
            DB::statement('UPDATE SHOP SET IsActive = 1');
        } catch (Exception $e) {
            //
        }

        try {
            DB::statement('ALTER TABLE SHOP ADD CONSTRAINT UQ_SHOP_NAME UNIQUE (Shop_Name)');
        } catch (Exception $e) {
            // may already exist
        }

        try {
            DB::statement("ALTER TABLE REVIEW MODIFY Status DEFAULT 'Approved'");
        } catch (Exception $e) {
            //
        }

        DB::table('review')->where('Status', 'Pending')->update(['Status' => 'Approved']);

        try {
            DB::statement('ALTER TABLE REVIEW ADD CONSTRAINT UQ_CUST_PROD_REVIEW UNIQUE (Customer_ID, Product_ID)');
        } catch (Exception $e) {
            // may already exist
        }

        try {
            DB::statement('ALTER TABLE USERR MODIFY IsActive DEFAULT 0');
        } catch (Exception $e) {
            //
        }

        try {
            DB::statement('ALTER TABLE USERR MODIFY IsVerified DEFAULT 0');
        } catch (Exception $e) {
            //
        }

        DB::table('userr')->whereNull('IsActive')->orWhereNull('IsVerified')->update(['IsActive' => 1, 'IsVerified' => 1]);
        DB::table('userr')->where('User_ID', 6)->update(['IsVerified' => 0, 'IsActive' => 0]);

        // 2. Recreate sequences
        $seqs = [
            'USER_SEQ' => 100, 'SHOP_SEQ' => 100, 'CATEGORY_SEQ' => 100,
            'PRODUCT_SEQ' => 100, 'SLOT_SEQ' => 100, 'ORDER_SEQ' => 100,
            'PAYMENT_SEQ' => 100, 'CART_SEQ' => 100, 'WISHLIST_SEQ' => 100,
            'REVIEW_SEQ' => 100, 'OFFER_SEQ' => 100,
        ];

        foreach ($seqs as $name => $start) {
            try {
                DB::statement("DROP SEQUENCE {$name}");
            } catch (Exception $e) {
                // may not exist
            }
            DB::statement("CREATE SEQUENCE {$name} START WITH {$start} INCREMENT BY 1 NOCACHE NOCYCLE");
        }

        // 3. Auto-increment triggers
        $triggers = [
            'TRG_USER_ID' => 'CREATE OR REPLACE TRIGGER TRG_USER_ID BEFORE INSERT ON USERR FOR EACH ROW BEGIN IF :NEW.User_ID IS NULL THEN :NEW.User_ID := USER_SEQ.NEXTVAL; END IF; END;',
            'TRG_SHOP_ID' => 'CREATE OR REPLACE TRIGGER TRG_SHOP_ID BEFORE INSERT ON SHOP FOR EACH ROW BEGIN IF :NEW.Shop_ID IS NULL THEN :NEW.Shop_ID := SHOP_SEQ.NEXTVAL; END IF; END;',
            'TRG_CATEGORY_ID' => 'CREATE OR REPLACE TRIGGER TRG_CATEGORY_ID BEFORE INSERT ON CATEGORYS FOR EACH ROW BEGIN IF :NEW.Category_ID IS NULL THEN :NEW.Category_ID := CATEGORY_SEQ.NEXTVAL; END IF; END;',
            'TRG_PRODUCT_ID' => 'CREATE OR REPLACE TRIGGER TRG_PRODUCT_ID BEFORE INSERT ON PRODUCT FOR EACH ROW BEGIN IF :NEW.Product_ID IS NULL THEN :NEW.Product_ID := PRODUCT_SEQ.NEXTVAL; END IF; END;',
            'TRG_SLOT_ID' => 'CREATE OR REPLACE TRIGGER TRG_SLOT_ID BEFORE INSERT ON COLLECTION_SLOT FOR EACH ROW BEGIN IF :NEW.Collection_Slot_ID IS NULL THEN :NEW.Collection_Slot_ID := SLOT_SEQ.NEXTVAL; END IF; END;',
            'TRG_ORDER_ID' => 'CREATE OR REPLACE TRIGGER TRG_ORDER_ID BEFORE INSERT ON ORDERS FOR EACH ROW BEGIN IF :NEW.Order_ID IS NULL THEN :NEW.Order_ID := ORDER_SEQ.NEXTVAL; END IF; END;',
            'TRG_PAYMENT_ID' => 'CREATE OR REPLACE TRIGGER TRG_PAYMENT_ID BEFORE INSERT ON PAYMENT FOR EACH ROW BEGIN IF :NEW.Payment_ID IS NULL THEN :NEW.Payment_ID := PAYMENT_SEQ.NEXTVAL; END IF; END;',
            'TRG_CART_ID' => 'CREATE OR REPLACE TRIGGER TRG_CART_ID BEFORE INSERT ON CART FOR EACH ROW BEGIN IF :NEW.Cart_ID IS NULL THEN :NEW.Cart_ID := CART_SEQ.NEXTVAL; END IF; END;',
            'TRG_WISHLIST_ID' => 'CREATE OR REPLACE TRIGGER TRG_WISHLIST_ID BEFORE INSERT ON WISHLIST FOR EACH ROW BEGIN IF :NEW.Wishlist_ID IS NULL THEN :NEW.Wishlist_ID := WISHLIST_SEQ.NEXTVAL; END IF; END;',
            'TRG_REVIEW_ID' => 'CREATE OR REPLACE TRIGGER TRG_REVIEW_ID BEFORE INSERT ON REVIEW FOR EACH ROW BEGIN IF :NEW.Review_ID IS NULL THEN :NEW.Review_ID := REVIEW_SEQ.NEXTVAL; END IF; END;',
            'TRG_OFFER_ID' => 'CREATE OR REPLACE TRIGGER TRG_OFFER_ID BEFORE INSERT ON OFFER FOR EACH ROW BEGIN IF :NEW.Offer_ID IS NULL THEN :NEW.Offer_ID := OFFER_SEQ.NEXTVAL; END IF; END;',
        ];

        foreach ($triggers as $name => $sql) {
            DB::statement($sql);
        }

        // 4. Business rule triggers
        DB::statement("CREATE OR REPLACE TRIGGER TRG_USER_VALIDATION BEFORE INSERT OR UPDATE ON USERR FOR EACH ROW BEGIN :NEW.FirstName := INITCAP(:NEW.FirstName); :NEW.LastName := INITCAP(:NEW.LastName); IF NOT REGEXP_LIKE(:NEW.FirstName, '^[a-zA-Z ]+$') THEN RAISE_APPLICATION_ERROR(-20010, 'First name can only contain letters.'); END IF; IF NOT REGEXP_LIKE(:NEW.LastName, '^[a-zA-Z ]+$') THEN RAISE_APPLICATION_ERROR(-20011, 'Last name can only contain letters.'); END IF; IF NOT REGEXP_LIKE(:NEW.Email, '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$') THEN RAISE_APPLICATION_ERROR(-20012, 'Invalid email address format.'); END IF; IF :NEW.Phone IS NOT NULL AND NOT REGEXP_LIKE(:NEW.Phone, '^[0-9]{11}$') THEN RAISE_APPLICATION_ERROR(-20013, 'Phone number must be exactly 11 digits.'); END IF; IF :NEW.passwrd NOT LIKE '$2y$%' THEN IF LENGTH(:NEW.passwrd) < 8 OR LENGTH(:NEW.passwrd) > 12 THEN RAISE_APPLICATION_ERROR(-20015, 'Password must be between 8 and 12 characters.'); END IF; IF NOT REGEXP_LIKE(:NEW.passwrd, '[A-Za-z]') OR NOT REGEXP_LIKE(:NEW.passwrd, '[0-9]') THEN RAISE_APPLICATION_ERROR(-20016, 'Password must contain at least one letter and one number.'); END IF; END IF; END;");

        DB::statement("CREATE OR REPLACE TRIGGER TRG_SHOP_VALIDATION BEFORE INSERT OR UPDATE ON SHOP FOR EACH ROW BEGIN IF TRIM(:NEW.Shop_Name) IS NULL THEN RAISE_APPLICATION_ERROR(-20020, 'Shop name cannot be empty or just spaces.'); END IF; END;");

        DB::statement("CREATE OR REPLACE TRIGGER TRG_PRODUCT_VALIDATION BEFORE INSERT OR UPDATE ON PRODUCT FOR EACH ROW BEGIN IF :NEW.Price <= 0 THEN RAISE_APPLICATION_ERROR(-20030, 'Product price must be greater than zero.'); END IF; END;");

        DB::statement("CREATE OR REPLACE TRIGGER TRG_SLOT_VALIDATION BEFORE INSERT ON COLLECTION_SLOT FOR EACH ROW BEGIN IF :NEW.Slot_Date < TRUNC(SYSDATE) THEN RAISE_APPLICATION_ERROR(-20040, 'Collection slots can only be created for future dates.'); END IF; END;");

        DB::statement("CREATE OR REPLACE TRIGGER TRG_REVIEW_VALIDATION BEFORE INSERT OR UPDATE ON REVIEW FOR EACH ROW DECLARE v_word_count NUMBER; BEGIN IF :NEW.Comments IS NOT NULL THEN v_word_count := LENGTH(:NEW.Comments) - LENGTH(REPLACE(:NEW.Comments, ' ', '')) + 1; IF v_word_count > 100 THEN RAISE_APPLICATION_ERROR(-20050, 'Review cannot exceed 100 words.'); END IF; END IF; END;");

        DB::statement("CREATE OR REPLACE TRIGGER TRG_24HR_BOOKING BEFORE INSERT ON ORDERS FOR EACH ROW DECLARE v_slot_date DATE; v_time_range VARCHAR2(20); v_slot_datetime TIMESTAMP; v_current_count NUMBER; v_max_orders NUMBER; BEGIN SELECT Slot_Date, Time_Range, Current_Order_Count, Max_Orders INTO v_slot_date, v_time_range, v_current_count, v_max_orders FROM COLLECTION_SLOT WHERE Collection_Slot_ID = :NEW.Collection_Slot_ID; IF v_current_count >= v_max_orders THEN RAISE_APPLICATION_ERROR(-20060, 'This collection slot is full. Maximum 20 orders allowed.'); END IF; IF v_time_range = '10:00-13:00' THEN v_slot_datetime := TO_TIMESTAMP(TO_CHAR(v_slot_date,'YYYY-MM-DD') || ' 10:00:00', 'YYYY-MM-DD HH24:MI:SS'); ELSIF v_time_range = '13:00-16:00' THEN v_slot_datetime := TO_TIMESTAMP(TO_CHAR(v_slot_date,'YYYY-MM-DD') || ' 13:00:00', 'YYYY-MM-DD HH24:MI:SS'); ELSIF v_time_range = '16:00-19:00' THEN v_slot_datetime := TO_TIMESTAMP(TO_CHAR(v_slot_date,'YYYY-MM-DD') || ' 16:00:00', 'YYYY-MM-DD HH24:MI:SS'); END IF; IF v_slot_datetime <= CURRENT_TIMESTAMP + INTERVAL '24' HOUR THEN RAISE_APPLICATION_ERROR(-20061, 'Collection slot must be booked at least 24 hours in advance.'); END IF; UPDATE COLLECTION_SLOT SET Current_Order_Count = Current_Order_Count + 1 WHERE Collection_Slot_ID = :NEW.Collection_Slot_ID; END;");

        DB::statement("CREATE OR REPLACE TRIGGER TRG_ORDER_PRODUCT_VAL BEFORE INSERT OR UPDATE ON ORDER_PRODUCT FOR EACH ROW DECLARE v_actual_price NUMBER(10,2); v_discount NUMBER(5,2) := 0; BEGIN IF :NEW.Quantity < 1 THEN RAISE_APPLICATION_ERROR(-20070, 'Order quantity must be at least 1.'); END IF; SELECT Price INTO v_actual_price FROM PRODUCT WHERE Product_ID = :NEW.Product_ID; IF :NEW.Offer_ID IS NOT NULL THEN BEGIN SELECT Discount_Percentage INTO v_discount FROM OFFER WHERE Offer_ID = :NEW.Offer_ID AND Is_Active = 1 AND TRUNC(SYSDATE) BETWEEN Start_Date AND End_Date; EXCEPTION WHEN NO_DATA_FOUND THEN v_discount := 0; END; END IF; :NEW.UnitPrice := v_actual_price * (1 - (NVL(v_discount, 0) / 100)); :NEW.Subtotal := :NEW.Quantity * :NEW.UnitPrice; END;");

        DB::statement("CREATE OR REPLACE TRIGGER TRG_ORDER_TOTAL AFTER INSERT OR UPDATE OR DELETE ON ORDER_PRODUCT FOR EACH ROW DECLARE v_total NUMBER(10,2); v_order_id NUMBER; v_customer_id NUMBER; v_order_date TIMESTAMP; v_week_order_count NUMBER; BEGIN IF DELETING THEN v_order_id := :OLD.Order_ID; ELSE v_order_id := :NEW.Order_ID; END IF; SELECT NVL(SUM(Subtotal), 0) INTO v_total FROM ORDER_PRODUCT WHERE Order_ID = v_order_id; SELECT Customer_ID, Order_Date INTO v_customer_id, v_order_date FROM ORDERS WHERE Order_ID = v_order_id; SELECT COUNT(*) INTO v_week_order_count FROM ORDERS WHERE Customer_ID = v_customer_id AND TRUNC(Order_Date, 'IW') = TRUNC(v_order_date, 'IW'); IF v_week_order_count >= 4 THEN v_total := v_total * 0.90; END IF; UPDATE ORDERS SET TotalAmount = v_total WHERE Order_ID = v_order_id; END;");

        DB::statement("CREATE OR REPLACE TRIGGER TRG_DEDUCT_STOCK AFTER INSERT ON ORDER_PRODUCT FOR EACH ROW DECLARE v_current_stock NUMBER; BEGIN SELECT Stock_Available INTO v_current_stock FROM PRODUCT WHERE Product_ID = :NEW.Product_ID; IF v_current_stock < :NEW.Quantity THEN RAISE_APPLICATION_ERROR(-20080, 'Insufficient stock available for this product.'); END IF; UPDATE PRODUCT SET Stock_Available = Stock_Available - :NEW.Quantity WHERE Product_ID = :NEW.Product_ID; END;");

        DB::statement('CREATE OR REPLACE TRIGGER TRG_EMPTY_CART_AFTER_ORDER AFTER INSERT ON ORDERS FOR EACH ROW DECLARE v_cart_id NUMBER; BEGIN SELECT Cart_ID INTO v_cart_id FROM CART WHERE Customer_ID = :NEW.Customer_ID; DELETE FROM CART_PRODUCT WHERE Cart_ID = v_cart_id; EXCEPTION WHEN NO_DATA_FOUND THEN NULL; END;');

        DB::statement("CREATE OR REPLACE TRIGGER TRG_RESTOCK_ON_CANCEL AFTER UPDATE OF Status ON ORDERS FOR EACH ROW WHEN (NEW.Status = 'Cancelled' AND OLD.Status != 'Cancelled') BEGIN UPDATE COLLECTION_SLOT SET Current_Order_Count = GREATEST(Current_Order_Count - 1, 0) WHERE Collection_Slot_ID = :NEW.Collection_Slot_ID; FOR item IN (SELECT Product_ID, Quantity FROM ORDER_PRODUCT WHERE Order_ID = :NEW.Order_ID) LOOP UPDATE PRODUCT SET Stock_Available = Stock_Available + item.Quantity WHERE Product_ID = item.Product_ID; END LOOP; END;");

        DB::statement("CREATE OR REPLACE TRIGGER TRG_FREEZE_COMPLETED_ORDERS BEFORE UPDATE ON ORDERS FOR EACH ROW BEGIN IF :OLD.Status IN ('Collected', 'Cancelled') THEN IF :NEW.Status != :OLD.Status OR :NEW.TotalAmount != :OLD.TotalAmount OR :NEW.Order_Date != :OLD.Order_Date THEN RAISE_APPLICATION_ERROR(-20090, 'Security Violation: Cannot modify an order that has already been completed or cancelled.'); END IF; END IF; END;");

        DB::statement("CREATE OR REPLACE TRIGGER TRG_PRODUCT_NAME_OVERLAP BEFORE INSERT OR UPDATE OF Product_Name ON PRODUCT FOR EACH ROW DECLARE v_exists NUMBER; BEGIN SELECT COUNT(*) INTO v_exists FROM PRODUCT p WHERE UPPER(TRIM(p.Product_Name)) = UPPER(TRIM(:NEW.Product_Name)) AND p.Product_ID != NVL(:NEW.Product_ID, -1); IF v_exists > 0 THEN RAISE_APPLICATION_ERROR(-20101, 'Overlap Error: The product name \"' || :NEW.Product_Name || '\" is already registered in the marketplace. Please use a unique name.'); END IF; END;");

        // 5. Procedure
        DB::statement("CREATE OR REPLACE PROCEDURE GENERATE_WEEKLY_SLOTS(p_start_date DATE) AS v_date DATE; v_day VARCHAR2(10); v_exists NUMBER; BEGIN FOR i IN 0..6 LOOP v_date := p_start_date + i; v_day := TO_CHAR(v_date, 'fmDay', 'NLS_DATE_LANGUAGE=ENGLISH'); IF v_day IN ('Wednesday', 'Thursday', 'Friday') THEN SELECT COUNT(*) INTO v_exists FROM COLLECTION_SLOT WHERE Slot_Date = v_date; IF v_exists = 0 THEN INSERT INTO COLLECTION_SLOT (Slot_Date, Time_Range, Day_Of_Week) VALUES (v_date, '10:00-13:00', v_day); INSERT INTO COLLECTION_SLOT (Slot_Date, Time_Range, Day_Of_Week) VALUES (v_date, '13:00-16:00', v_day); INSERT INTO COLLECTION_SLOT (Slot_Date, Time_Range, Day_Of_Week) VALUES (v_date, '16:00-19:00', v_day); END IF; END IF; END LOOP; COMMIT; END;");

        // 6. Auth function (checks user exists & is active — Oracle cannot verify bcrypt hashes)
        DB::statement("CREATE OR REPLACE FUNCTION func_custom_auth (p_username IN VARCHAR2, p_password IN VARCHAR2) RETURN BOOLEAN AS l_active NUMBER; BEGIN SELECT IsActive INTO l_active FROM USERR WHERE UPPER(TRIM(Email)) = UPPER(TRIM(p_username)) AND UPPER(URole) IN ('ADMIN', 'TRADER'); IF l_active = 1 THEN RETURN TRUE; END IF; RETURN FALSE; EXCEPTION WHEN NO_DATA_FOUND THEN RETURN FALSE; END;");
    }

    public function down(): void
    {
        // Reverse is not practical for Oracle triggers/sequences — they are recreated anyway
    }
};
