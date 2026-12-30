# Princípio Aberto/Fechado (OCP)
Princípio Aberto/Fechado (Open/Closed Principle), o "O" do SOLID, é um dos princípios  fundamentais da programação orientada a objetos. Ele afirma que um classe deve ser aberta para extensão, mas fechada para modificação.

Isso significa que você deve ser capaz de adicionar novos comportamentos a uma classe existente sem alterar seu código-fonte.

## Vantagens de seguir o OCP:
- Facilita a manutenção do código, pois novas funcionalidades podem ser adicionadas sem modificar o código existente.
- Reduz o risco de introduzir bugs em código existente, já que você não está alterando o comportamento de classes já testadas e validadas.
- Promove a reutilização de código, permitindo que novas funcionalidades sejam implementadas através de herança ou composição.

## Desvantagens do OCP:
- Pode levar a uma maior complexidade do código, já que você pode acabar com muitas classes e interfaces para suportar diferentes comportamentos.
- Pode ser difícil de implementar corretamente, especialmente em sistemas legados, onde o código existente pode não ter sido projetado com o OCP em mente.

## Conclusão
O Princípio Aberto/Fechado é uma prática recomendada na programação orientada a objetos, pois promove a extensibilidade e a manutenção do código. No entanto, é importante equilibrar a aplicação do OCP com a simplicidade do código, evitando criar uma estrutura excessivamente complexa.
