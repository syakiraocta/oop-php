<?php 
    class Mahasiswa
    {
        //list of properties
        public $nim;
        public $nama;
        public $programStudi;

        // Method untuk mengisi data
        function setData($nim,$nama,$programStudi)
        {
            $this->nim=$nim;
            $this->nama=$nama;
            $this->programStudi=$programStudi;
        }
        // Method untuk mengambil data dalam bentuk array
        function getData()
        {
            return[
                'nim' =>$this->nim,
                'nama' =>$this->nama,
                'programStudi' =>$this->programStudi,
            ];
        }
        //Method cettak langsung pada layar (tanpa "Array")
        function tampilkanData()
        {
            echo "NIM : " .$this->nim ."<br>";
            echo "Nama : "  .$this->nama ."<br>";
            echo "Program Studi : " .$this->programStudi. "<br> <br>";
            
        }
    }