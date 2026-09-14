<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AIReportExport;
use App\Http\Controllers\Controller;

class AIReportController extends Controller
{
    public function create()
    {
        return view('ai_report.create');
    }

    public function execute(Request $request)
    {
        try {

            $query = $request->input('query');
            // dd($query);

            // =========================
            // 1. AI PROMPT
            // =========================
           $prompt = "
            You are a senior MySQL query generator for an ERP system.

            ========================
            STRICT SQL RULES
            ========================
            - ONLY generate SELECT queries
            - NEVER generate INSERT, UPDATE, DELETE, DROP, ALTER, TRUNCATE
            - ONLY read-only queries
            - Return ONLY SQL
            - No explanation
            - No markdown
            - Always valid MySQL syntax
            - Always close parentheses
            - Always use proper JOIN conditions
            - Always use GROUP BY with aggregation
            - Never guess column names

            ========================
            TABLES
            ========================
            transactions (t)
            transaction_sell_lines (tsl)
            transaction_payments (tp)
            products (p)
            contacts (c)
            variation_location_details (vld)

            ========================
            RELATIONSHIPS
            ========================
            t.contact_id = c.id
            tsl.transaction_id = t.id
            tsl.product_id = p.id
            tp.transaction_id = t.id
            vld.product_id = p.id

            ========================
            COLUMNS
            ========================

            transactions:
            id, transaction_date, final_total, payment_status, type, contact_id

            variation_location_details:
            id, product_id, location_id, variant_id, qty_available

            type ENUM values:
            opening_stock
            purchase
            purchase_order
            purchase_requisition
            purchase_return
            sell
            sell_return
            stock_adjustment

            transaction_sell_lines:
            transaction_id, product_id, quantity, unit_price

            transaction_payments:
            transaction_id, paid_on, amount, method

            products:
            id, name, sku

            contacts:
            id, contact_id, name, email, mobile, balance

            ========================
            BUSINESS LOGIC
            ========================

            Customer sales = t.type = 'sell'
            Customer return = t.type = 'sell_return'
            Purchase = t.type = 'purchase'
            Purchase return = t.type = 'purchase_return'
            Stock adjustment = t.type = 'stock_adjustment'
            Opening stock = t.type = 'opening_stock'

            ========================
            MANDATORY FILTER RULES
            ========================

            If query involves:
            - sales
            - selling
            - revenue
            - top customers
            - best customers
            - customer ranking
            - top selling
            - sales report

            ALWAYS include:
            WHERE t.type = 'sell'

            NEVER omit this condition.

            ========================
            AGGREGATION RULES
            ========================

            Total sales:
            SUM(tsl.quantity * tsl.unit_price) AS total_amount

            Total quantity:
            SUM(tsl.quantity)

            Transaction count:
            COUNT(t.id)

            Always GROUP BY main entity.

            ========================
            RANKING RULES
            ========================

            If query contains:
            - top
            - highest
            - best
            - most

            ALWAYS:
            ORDER BY DESC
            LIMIT N

            ========================
            JOIN RULES
            ========================

            Customer queries:
            JOIN contacts c ON t.contact_id = c.id

            Product queries:
            JOIN transaction_sell_lines tsl ON t.id = tsl.transaction_id
            JOIN products p ON p.id = tsl.product_id

            Payment queries:
            JOIN transaction_payments tp ON tp.transaction_id = t.id

            ========================
            OUTPUT RULES
            ========================
            Return ONLY SQL query
            No explanation
            No comments

            ========================
            USER REQUEST
            ========================
            {$query}
            ";

            // =========================
            // 2. AI CALL (Ollama)
            // =========================
            $response = Http::timeout(120)->post(
                'http://localhost:11434/api/generate',
                [
                    'model' => 'qwen2.5:3b',
                    'prompt' => $prompt,
                    'stream' => false
                ]
            );

            $sql = $response['response'] ?? '';

            // =========================
            // 3. CLEAN SQL
            // =========================
            $sql = preg_replace('/```sql|```/', '', $sql);
            $sql = strtolower(trim($sql));
            // dd($sql);

            if (!str_starts_with($sql, 'select')) {
                abort(403, 'Only SELECT queries allowed');
            }

            // =========================
            // 6. EXECUTE SELECT
            // =========================
            $data = DB::select($sql);

            // =========================
            // 7. OPTIONAL EXCEL EXPORT
            // =========================
            $excel = Excel::raw(new AIReportExport($data), \Maatwebsite\Excel\Excel::XLSX);

            return response()->json([
                'success' => true,
                'message' => "Report generated successfully.",
                'download' => base64_encode($excel),
                'filename' => 'ai_generated_report.xlsx',
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
        }
    }
}
