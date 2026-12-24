<php>
namespace App\ ervices;

use App\Providers\AppServiceProvider;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InventoryService
{
    public function getStockMovements($productId)
    {
        try {
            return StockMovement::where('product_id', $productId)->get();
        } catch (\Exception $e) {
            Log::error('Error fetching stock movements: ' . $e->getMessage());
            return [];
        }
    }

    public function updateStock($productId, $quantity)
    {
        try {
            DB::beginTransaction();

            $stockMovement = new StockMovement();
            $stockMovement->product_id = $productId;
            $stockMovement->quantity = $quantity;
            $stockMovement->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating stock: ' . $e->getMessage());
        }
    }
}


</php>

<php>


</php>
