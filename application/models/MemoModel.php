<?php
defined('BASEPATH') or exit('No direct script access allowed');

    class MemoModel extends CI_Model
    {

        function __construct()
        {

            parent::__construct();
            $this->db = $this->db;
            $this->db1 = $this->load->database('farika', TRUE);
            $this->db2 = $this->load->database('farika-tax', TRUE);

        }
    }