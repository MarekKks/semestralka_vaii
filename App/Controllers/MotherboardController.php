<?php

namespace App\Controllers;

use App\Models\MemoryType;
use App\Models\Motherboard;
use App\Models\Socket;
use App\Models\Manufacturer;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class MotherboardController extends BaseController {

    public function index(Request $request): Response {
        return $this->html([
            'motherboards' => Motherboard::getAll(),
            'sockets' => Socket::getAll(),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
        ]);
    }

    public function add(Request $request): Response {
        if ($this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        return $this->html([
            'motherboard' => new Motherboard(),
            'sockets' => Socket::getAll(),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
            ]);
        }
        return $this->redirect($this->url('home.index'));
    }

    public function edit(Request $request): Response {
        if ($this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        return $this->html([
            'motherboard' => $this->findMotherboard($request),
            'sockets' => Socket::getAll(),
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
            $motherboard = $isEdit ? $this->findMotherboard($request) : new Motherboard();

            $memoryType = $data['memory_type_id'] ?? null;
            $manufacturer = $data['manufacturer_id'] ?? null;
            $socket = $data['socket_id'] ?? null;

            $name = $data['name'] ?? null;
            $price = $data['price'] ?? null;

            if($name === null || $price === null || $memoryType === null || $manufacturer === null || $socket === null) {
                $error = 'Musia byt vyplnenen vsetky polozky';
                return $this->erroMessage($isEdit, $error, $motherboard);
            }

            if(!is_numeric($memoryType) || !is_numeric($manufacturer) || !is_numeric($socket) ) {
                $error = 'Chyba pri vlozeni';
                return $this->erroMessage($isEdit, $error, $motherboard);
            }

            if($memoryType < 0 || $manufacturer < 0 || $socket < 0) {
                $error = 'Chyba pri vlozeni';
                return $this->erroMessage($isEdit, $error, $motherboard);
            }

            if(Socket::getOne($socket) == null || Manufacturer::getOne($manufacturer) == null || MemoryType::getOne($memoryType) == null) {
                $error = 'Chyba pri vlozeni';
                return $this->erroMessage($isEdit, $error, $motherboard);
            }
            
            if(!is_string($name) || trim($name) == '' || !is_numeric($price) || $price < 0) {
                 $error = 'Musia byt vyplnene vsetky polozky';
                 return $this->erroMessage($isEdit, $error, $motherboard);
            }

            $motherboard->setFromRequest($request);
            $motherboard->save();
            return $this->redirect($this->url('motherboard.index'));
        }
        return $this->redirect($this->url('home.index'));
    }

       public function delete(Request $request): Response {
        if ($request->isPost() && $this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
            $motherboard = $this->findMotherboard($request);
            $motherboard->delete();
            return $this->redirect($this->url('motherboard.index'));
        }

        return $this->redirect($this->url('home.index'));
    }

    private function findMotherboard(Request $request): Motherboard {
        $motherboard = Motherboard::getOne((int)$request->value('id'));
        if ($motherboard === null) {
            throw new HttpException(404, 'Matičná doska neexistuje.');
        }
        return $motherboard;
    }

    private function erroMessage(bool $isEdit,string $error,Motherboard $motherboard): Response {
        if($isEdit) {
            return $this->html([
                'error' => $error,
                'motherboard' => $motherboard,
                'sockets' => Socket::getAll(),
                'manufacturers' => Manufacturer::getAll(),
                'memoryTypes' => MemoryType::getAll()
            ], 'edit');
        } else {
            return $this->html([
                'error' => $error,
                'motherboard' => $motherboard,
                'sockets' => Socket::getAll(),
                'manufacturers' => Manufacturer::getAll(),
                'memoryTypes' => MemoryType::getAll()
            ], 'add');
        }
    }
}
