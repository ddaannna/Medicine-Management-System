<?php
namespace App\Models;

use App\Database\MedicineRepository;

class Medicine extends MedicineRepository
{
    public function fetchMedicines()
    {
        return $this->getMedicines();
    }

    public function addMedicine($medicineName, $manufacturer, $categoryId, $unitPrice)
    {
        return $this->createMedicine($medicineName, $manufacturer, $categoryId, $unitPrice);
    }

    public function editMedicine($medicineId, $medicineName, $manufacturer, $unitPrice)
    {
        return $this->updateMedicine($medicineId, $medicineName, $manufacturer, $unitPrice);
    }
    public function removeMedicine($medicineId)
    {
        return $this->deleteMedicine($medicineId);
    }
    public function fecthCategories()
    {
        return $this->getCategories();
    }
}