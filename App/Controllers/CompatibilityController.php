<?php

namespace App\Controllers;

use App\Models\Cpu;
use App\Models\Ram;
use App\Models\Motherboard;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class CompatibilityController extends BaseController {

    public function authorize(Request $request, string $action): bool {
        if ($action === 'index') {
            return $this->user->isLoggedIn();
        }

        if ($action === 'check') {
            return $this->user->isLoggedIn();
        }
        return true;
    }


    public function index(Request $request): Response {
        return $this->html([
            'cpus' => Cpu::getAll(),
            'motherboards' => Motherboard::getAll(),
            'rams' => Ram::getAll()
        ]);
    }

    public function check(Request $request): Response {
        if ($request->isPost()) {
            $cpu_id = $request->value('cpu_id');
            $motherboard_id = $request->value('motherboard_id');
            $ram_id = $request->value('ram_id');

            $cpu_compatible = false;
            $ram_compatible = false;

            if ($cpu_id <= 0 || $motherboard_id <= 0 || $ram_id <= 0) {
                return $this->html([
                    'error' => 'Chyba',
                    'cpus' => Cpu::getAll(),
                    'motherboards' => Motherboard::getAll(),
                    'rams' => Ram::getAll()
                ], 'index');
            }

            $cpu = Cpu::getOne($cpu_id);
            $motherboard = Motherboard::getOne($motherboard_id);
            $ram = Ram::getOne($ram_id);

            if ($cpu == null || $motherboard == null || $ram == null) {
                return $this->html([
                    'error' => 'Chyba, nevyplnení údaj z formulára alebo daná položka neexistuje',
                    'cpus' => Cpu::getAll(),
                    'motherboards' => Motherboard::getAll(),
                    'rams' => Ram::getAll()
                ], 'index');
            }

            if($motherboard->getSocketId() == $cpu->getSocketId()) {
                $cpu_compatible = true;
            }

            if($motherboard->getMemoryTypeId() == $ram->getMemoryTypeId()) {
                $ram_compatible = true;
            }

            return $this->html([
                'cpuCompatible' => $cpu_compatible,
                'ramCompatible' => $ram_compatible,
                'cpu' => $cpu,
                'motherboard' => $motherboard,
                'ram' => $ram,
                'cpus' => Cpu::getAll(),
                'motherboards' => Motherboard::getAll(),
                'rams' => Ram::getAll()
            ], 'index');
        }

        return $this->redirect($this->url('compatibility.index'));
    }
}