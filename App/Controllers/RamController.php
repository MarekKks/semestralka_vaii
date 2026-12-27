<?php

namespace App\Controllers;

use App\Models\Ram;
use App\Models\MemoryType;
use App\Models\Manufacturer;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class RamController extends BaseController {

    public function index(Request $request): Response {
        return $this->html([
            'rams' => Ram::getAll(),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
            ]);
    }

    public function add(Request $request): Response {
        if ($this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        return $this->html([
            'ram' => new Ram(),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
            ]);
        }
        return $this->redirect($this->url('home.index'));
    }

    public function edit(Request $request): Response {
        if ($this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        return $this->html([
            'ram' => $this->findRam($request),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
            ]);
        }
        return $this->redirect($this->url('home.index'));
    }

    public function save(Request $request): Response {
        if ($request->isPost() && $this->user->isLoggedIn() && $this->user->getRole() == 'admin') {

           $data = $request->post();
            $error = null;
            $isEdit = (int) $request->value('id') > 0;
            $ram = $isEdit ? $this->findRam($request) : new Ram();

            $memoryType = $data['memory_type_id'] ?? null;
            $manufacturer = $data['manufacturer_id'] ?? null;

            $name = $data['name'] ?? null;
            $price = $data['price'] ?? null;

            if($name === null || $price === null || $memoryType === null || $manufacturer === null) {
                $error = 'Musia byt vyplnenen vsetky polozky';
                return $this->erroMessage($isEdit, $error, $ram);
            }

            if(!is_numeric($memoryType) || !is_numeric($manufacturer)) {
                $error = 'Chyba pri vlozeni';
                return $this->erroMessage($isEdit, $error, $ram);
            }

            if($memoryType < 0 || $manufacturer < 0) {
                $error = 'Chyba pri vlozeni';
                return $this->erroMessage($isEdit, $error, $ram);
            }

            if(Manufacturer::getOne($manufacturer) == null || MemoryType::getOne($memoryType) == null) {
                $error = 'Chyba pri vlozeni';
                return $this->erroMessage($isEdit, $error, $ram);
            }
            
            if(!is_string($name) || trim($name) == '' || !is_numeric($price) || $price < 0) {
                 $error = 'Musia byt vyplnene vsetky polozky';
                 return $this->erroMessage($isEdit, $error, $ram);
            }

            $ram->setFromRequest($request);
            $ram->save();
            return $this->redirect($this->url('ram.index'));
        }
        return $this->redirect($this->url('home.index'));
    }

       public function delete(Request $request): Response {
        if ($request->isPost() && $this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
            $ram = $this->findRam($request);
            $ram->delete();
            return $this->redirect($this->url('ram.index'));
        }

        return $this->redirect($this->url('home.index'));
    }

    private function findRam(Request $request): Ram {
        $ram = Ram::getOne((int)$request->value('id'));
        if ($ram === null) {
            throw new HttpException(404, 'Matičná doska neexistuje.');
        }
        return $ram;
    }
    
    private function erroMessage(bool $isEdit, string $error, Ram $ram): Response {
        if($isEdit) {
            return $this->html([
                'error' => $error,
                'cpu' => $ram,
                'memoryTypes' => MemoryType::getAll(),
                'manufacturers' => Manufacturer::getAll()
            ], 'edit');
        } else {
            return $this->html([
                'error' => $error,
                'cpu' => $ram,
                'manufacturers' => Manufacturer::getAll(),
                'memoryTypes' => MemoryType::getAll()
            ], 'add');
        }
    }

}


?>