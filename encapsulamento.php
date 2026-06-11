<?php
/**
 * ENCAPSULAMENTO EM PHP
 * 
 * Encapsulamento é um dos pilares da Orientação a Objetos.
 * A ideia é esconder os dados internos da classe e controlar
 * o acesso a eles através de métodos públicos (getters/setters).
 */
class Pessoa {

  // ATRIBUTOS PRIVADOS — só a própria classe pode acessar diretamente.
  // Nenhum código externo consegue fazer $p->nome = 'x' por exemplo.
  private $nome;
  private $email;
  private $idade;

  // CONSTRUTOR — inicializa o objeto já passando pelos setters,
  // garantindo que os dados são validados desde o primeiro momento.
  public function __construct($nome, $email, $idade) {
    $this->setNome($nome);
    $this->setEmail($email);
    $this->setIdade($idade);
  }

  // GETTERS — métodos públicos que permitem LER os atributos privados.
  // O mundo externo acessa os dados só por aqui.
  public function getNome()  { return $this->nome; }
  public function getEmail() { return $this->email; }
  public function getIdade() { return $this->idade; }

  // SETTERS — métodos públicos que permitem ALTERAR os atributos.
  // O ponto chave: aqui você pode colocar regras e validações.

  public function setNome($n) {
    // trim() remove espaços extras — ninguém salva ' Emanuel ' por acidente
    $this->nome = trim($n);
  }

  public function setEmail($e) {
    // Validação: se não for um email válido, lança uma exceção.
    // Sem encapsulamento, qualquer valor entraria sem verificação.
    if (!filter_var($e, FILTER_VALIDATE_EMAIL))
      throw new Exception("Email inválido");
    $this->email = $e;
  }

  public function setIdade($i) {
    // Garante que idade nunca seja negativa, independente do que vier.
    // (int) converte para inteiro, max(0, ...) nunca deixa ser menor que 0.
    $this->idade = max(0, (int)$i);
  }

  // __toString é chamado automaticamente quando você faz echo no objeto.
  public function __toString() {
    return "{$this->nome} <{$this->email}> — {$this->idade} anos";
  }
}

$p = new Pessoa('Emanuel', 'emanuel@gmail.com', 17);
echo $p;
// Saída: Emanuel <emanuel@gmail.com> — 17 anos

// EXEMPLO: o encapsulamento protegendo os dados
// $p->email = 'isso quebraria tudo';  // ❌ Fatal error — atributo privado
// $p->setEmail('isso quebraria tudo'); // ❌ Exception — validação do setter
// $p->setEmail('certo@email.com');     // ✅ Funciona