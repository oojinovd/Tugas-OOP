<?php
class HomeController extends Controller {
    public function index() {
        $tanamanModel = $this->model("Tanaman");
        $data["tanaman"] = $tanamanModel->getTanaman();
        $this->view("home", $data);
    }
}
