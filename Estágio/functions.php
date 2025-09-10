<?php
require 'conect.php';
class FunctionAluno{
	private $db;
	public function __construct(){
		$this->db = DBConnection::getInstance();
	}
	public function vincular_aluno($idA, $idE){
		$sql = "INSERT INTO alunoesporte (idAluno, idEsporte) 
                    VALUES ('$idA', '$idE')";
					$this->db->query($sql);
	}
	public function select_aluno($idA) {
    $sql = "SELECT nomeAluno FROM aluno WHERE idAluno = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':id', $idA);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_OBJ);
    
    if ($result) {
        return $result->nomeAluno;
    }
    return null;
	}
	public function deletar_esporte_from_aluno($idA, $idE) {
    	$sql = "DELETE FROM alunoesporte WHERE idAluno='$idA' AND idEsporte='$idE'";
    	$this->db->query($sql);
	}
	public function read_data_aluno(){
		$sql = "SELECT * FROM aluno";
		$bind = $this->db->query($sql);
		while ($obj=$bind->fetchObject()){
			$line[] = $obj;
		}
		if(!empty($line)){
			return $line;
		}
	}

	public function insert_data_aluno($nomeAluno, $matricula, $dataNasc, $genero, $numeroDoc, $identidadeFrente, $identidadeVerso){
		$sql = "INSERT INTO aluno (nomeAluno, matricula, dataNasc, genero, numeroDoc, identidadefrente, identidadeVerso) 
                    VALUES ('$nomeAluno', '$matricula', '$dataNasc', '$genero', '$numeroDoc', '$identidadeFrente', '$identidadeVerso')";
					$this->db->query($sql);
	}					

	public function edit_aluno($idA){
		$sql = "SELECT * FROM aluno WHERE idAluno='$idA'";
		$bind = $this->db->query($sql);
		while ($obj = $bind->fetchObject()){
			$line = $obj;
		}
		return $line; 
	} 

	public function edit_data_aluno($idA, $nomeAluno, $matricula, $dataNasc, $genero, $numeroDoc, $identidadeFrente, $identidadeVerso){                    
		$sql = "UPDATE aluno SET nomeAluno='$nomeAluno', matricula= '$matricula', dataNasc= '$dataNasc', genero= '$genero', 
		numeroDoc= '$numeroDoc', identidadefrente='$identidadeFrente', identidadeVerso='$identidadeVerso' WHERE idAluno='$idA'";
		$this->db->query($sql);
	}

	public function delete_aluno($idA){
		$sql = "DELETE FROM aluno WHERE idAluno='$idA'";
		$this->db->query($sql);
	}

	public function read_alunos_por_esporte($idE) {
    $sql = "SELECT a.* FROM aluno a 
            INNER JOIN alunoesporte ae ON a.idAluno = ae.idAluno 
            WHERE ae.idEsporte = :idEsporte";
    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':idEsporte', $idE);
    $stmt->execute();
    
    $line = [];
    while ($obj = $stmt->fetchObject()) {
        $line[] = $obj;
    }
    return $line;
	}
	public function get_aluno_completo($idA) {
		$sql = "SELECT * FROM aluno WHERE idAluno = :id";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(':id', $idA);
		$stmt->execute();
		
		return $stmt->fetch(PDO::FETCH_OBJ);
	}
}

class FunctionEsporte{
	private $db;
	public function __construct(){
		$this->db = DBConnection::getInstance();
	}

	public function select_esporte($idE) {
    $sql = "SELECT nomeEsporte FROM esporte WHERE idEsporte = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':id', $idE);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_OBJ);
    
    if ($result) {
        return $result->nomeEsporte;
    }
    return null;
	}

	public function deletar_aluno($idA, $idE){
		$sql = "DELETE FROM alunoesporte WHERE idAluno='$idA' AND idEsporte='$idE' )";
					$this->db->query($sql);
	}

	public function read_data_esporte(){
		$sql = "SELECT * FROM esporte";
		$bind = $this->db->query($sql);
		while ($obj=$bind->fetchObject()){
			$line[] = $obj;
		}
		if(!empty($line)){
			return $line;
		}
	}

	public function insert_data_esporte($nomeEsporte){
		$sql = "INSERT INTO esporte (nomeEsporte)
                     VALUES ('$nomeEsporte')";
		$this->db->query($sql);
	}

	public function edit_esporte($idE){
		$sql = "SELECT * FROM esporte WHERE idEsporte='$idE'";
		$bind = $this->db->query($sql);
		while ($obj = $bind->fetchObject()){
			$line = $obj;
		}
		return $line; 
	} 

	public function edit_data_esporte($idE, $nomeEsporte){                    
		$sql = "UPDATE esporte SET nomeEsporte='$nomeEsporte' WHERE idEsporte='$idE'";
		$this->db->query($sql);
	}

	public function delete_esporte($idE){
		$sql = "DELETE FROM esporte WHERE idEsporte='$idE'";
		$this->db->query($sql);
	}

	public function read_esportes_por_aluno($idA) {
    $sql = "SELECT e.* FROM esporte e 
            INNER JOIN alunoesporte ae ON e.idEsporte = ae.idEsporte 
            WHERE ae.idAluno = :idAluno";
    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':idAluno', $idA);
    $stmt->execute();
    
    $line = [];
    while ($obj = $stmt->fetchObject()) {
        $line[] = $obj;
    }
    return $line;
	}
}

?>