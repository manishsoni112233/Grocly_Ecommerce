<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            DECLARE
                v_constraint_name VARCHAR2(100);
            BEGIN
                SELECT CONSTRAINT_NAME INTO v_constraint_name
                FROM USER_CONSTRAINTS
                WHERE TABLE_NAME = 'ORDERS'
                  AND CONSTRAINT_TYPE = 'C'
                  AND CONSTRAINT_NAME LIKE 'SYS%'
                  AND EXISTS (
                    SELECT 1 FROM USER_CONS_COLUMNS
                    WHERE TABLE_NAME = 'ORDERS'
                      AND COLUMN_NAME = 'STATUS'
                      AND CONSTRAINT_NAME = USER_CONSTRAINTS.CONSTRAINT_NAME
                  );

                EXECUTE IMMEDIATE 'ALTER TABLE ORDERS DROP CONSTRAINT ' || v_constraint_name;
            EXCEPTION
                WHEN NO_DATA_FOUND THEN NULL;
            END;
        ");

        DB::statement("
            ALTER TABLE ORDERS
            ADD CONSTRAINT CK_ORDERS_STATUS
            CHECK (Status IN ('Pending', 'Processing', 'Ready', 'Collected', 'Cancelled'))
        ");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE ORDERS DROP CONSTRAINT CK_ORDERS_STATUS");
    }
};
