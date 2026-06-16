# Sistema de Avaliação da Educação Profissional

## Avaliação Prática de Desenvolvimento Back-end com PHP e MySQL

---

## ORIENTAÇÕES GERAIS

* É proibido o uso de internet durante a execução da prova.
* Utilize apenas os recursos disponibilizados pelo avaliador.
* O sistema deverá ser desenvolvido utilizando PHP e MySQL.
* O front-end será fornecido pelo avaliador.

---

## CONTEXTUALIZAÇÃO

A Escola Técnica Futuro Digital está passando por um processo de modernização de seus serviços internos e identificou a necessidade de melhorar o controle dos computadores distribuídos em seus laboratórios de informática.

Atualmente, as informações dos equipamentos são armazenadas em planilhas eletrônicas, dificultando a atualização dos registros, a consulta rápida dos dados e o acompanhamento dos computadores em manutenção.

Com o objetivo de otimizar esse processo, a escola contratou uma empresa de desenvolvimento de software para criar um sistema web de gerenciamento de computadores. A interface do sistema já foi desenvolvida e validada pela equipe responsável pelo projeto.

Como desenvolvedor(a) da equipe, sua responsabilidade será implementar o back-end da aplicação, criando o banco de dados e desenvolvendo as funcionalidades necessárias para realizar as operações de cadastro, consulta, atualização e exclusão dos registros de computadores, conforme o modelo de dados disponibilizado pelo cliente.

---

## DIAGRAMA DE ENTIDADE E RELACIONAMENTO (DER)

### COMPUTADOR

| Campo               | Tipo         |
| ------------------- | ------------ |
| id_computador       | PK INT       |
| patrimonio          | VARCHAR(20)  |
| nome                | VARCHAR(100) |
| laboratorio         | VARCHAR(50)  |
| sistema_operacional | VARCHAR(50)  |
| status              | VARCHAR(20)  |

---

## CRITÉRIOS DE AVALIAÇÃO

| Critério       |      Pontuação |
| -------------- | -------------: |
| Banco de Dados |      25 pontos |
| CRUD Completo  |      60 pontos |
| Organização    |      15 pontos |
| **Total**      | **100 pontos** |

---

## ENTREGAS

1. **banco.sql**
2. **conexao.php**
3. **listar.php** *(já existe uma parte implementada)*
4. **salvar.php**
5. **excluir.php**
6. **atualizar.php**
7. **editar.php** *(já existe uma parte implementada)*

---

## OBSERVAÇÕES

* O banco de dados deverá ser criado com base no DER fornecido.
* O estudante deverá implementar as operações de cadastro, consulta, atualização e exclusão utilizando PHP e MySQL.
* Os arquivos fornecidos pelo avaliador poderão ser complementados, mas sua estrutura principal deverá ser mantida.
* Mesmo que alguma funcionalidade não seja concluída, mantenha a navegação entre as páginas implementadas.

---
