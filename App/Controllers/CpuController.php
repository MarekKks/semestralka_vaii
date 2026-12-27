<?php

namespace App\Controllers;

use App\Models\Cpu;
use App\Models\Socket;
use App\Models\Manufacturer;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class CpuController extends BaseController {

    public function index(Request $request): Response {
        return $this->html([
            'cpus' => Cpu::getAll(),
            'sockets' => Socket::getAll(),
            'manufacturers' => Manufacturer::getAll()
        ]);
    }

    public function add(Request $request): Response {
        if ($this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        return $this->html([
            'cpu' => new Cpu(),
            'sockets' => Socket::getAll(),
            'manufacturers' => Manufacturer::getAll()
        ]);
        }
        return $this->redirect($this->url('cpu.index'));
    }

    public function edit(Request $request): Response {
        if ($this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        return $this->html([
            'cpu' => $this->findCpu($request),
            'sockets' => Socket::getAll(),
            'manufacturers' => Manufacturer::getAll()
            ]);
        }
        return $this->redirect($this->url('home.index'));
    }

    public function save(Request $request): Response {
        if ($request->isPost() && $this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        
            $data = $request->post();
            $error = null;
            $isEdit = (int) $request->value('id') > 0;
            $cpu = $isEdit ? $this->findCpu($request) : new Cpu();

            $manufacturer = $data['manufacturer_id'] ?? null;
            $socket = $data['socket_id'] ?? null;

            $name = $data['name'] ?? null;
            $price = $data['price'] ?? null;

            if($name === null || $price === null || $manufacturer === null || $socket === null) {
                $error = 'Musia byt vyplnenen vsetky polozky';
                return $this->erroMessage($isEdit, $error, $cpu);
            }

            if(!is_numeric($manufacturer) || !is_numeric($socket) ) {
                $error = 'Chyba pri vlozeni';
                return $this->erroMessage($isEdit, $error, $cpu);
            }

            if($manufacturer < 0 || $socket < 0) {
                $error = 'Chyba pri vlozeni';
                return $this->erroMessage($isEdit, $error, $cpu);
            }

            if(Socket::getOne($socket) == null || Manufacturer::getOne($manufacturer) == null) {
                $error = 'Chyba pri vlozeni';
                return $this->erroMessage($isEdit, $error, $cpu);
            }
            
            if(!is_string($name) || trim($name) == '' || !is_numeric($price) || $price < 0) {
                 $error = 'Musia byt vyplnene vsetky polozky';
                 return $this->erroMessage($isEdit, $error, $cpu);
            }

            $cpu->setFromRequest($request);
            $cpu->save();
            return $this->redirect($this->url('cpu.index'));
        }

        return $this->redirect($this->url('home.index'));
    }

    public function delete(Request $request): Response {
        if ($request->isPost() && $this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
            $cpu = $this->findCpu($request);
            $cpu->delete();
            return $this->redirect($this->url('cpu.index'));
        }

        return $this->redirect($this->url('home.index'));
    }

    private function findCpu(Request $request): Cpu {
        $cpu = Cpu::getOne((int)$request->value('id'));
        if ($cpu === null) {
            throw new HttpException(404, 'Procesor neexistuje.');
        }
        return $cpu;
    }

    private function erroMessage(bool $isEdit, string $error, Cpu $cpu): Response {
        if($isEdit) {
            return $this->html([
                'error' => $error,
                'cpu' => $cpu,
                'sockets' => Socket::getAll(),
                'manufacturers' => Manufacturer::getAll()
            ], 'edit');
        } else {
            return $this->html([
                'error' => $error,
                'cpu' => $cpu,
                'sockets' => Socket::getAll(),
                'manufacturers' => Manufacturer::getAll()
            ], 'add');
        }
    }

}


?>