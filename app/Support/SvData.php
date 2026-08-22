<?php

namespace App\Support;

/**
 * Sondagem — dados fictícios do vertical de pesquisas e formulários.
 *
 * Porte 1:1 de `survey/react/src/data/mock.ts`. As respostas são geradas por um
 * PRNG determinístico (mulberry32, semente 20260821) que atravessa o motor de
 * lógica condicional — a mesma aritmética de 32 bits do JavaScript, para que os
 * números do resumo batam com os do React.
 */
class SvData
{
    // =====================================================================
    // Imagens — conjuntos Unsplash curados (ids já verificados no monorepo)
    // =====================================================================

    /** @var array<string,array<int,string>> */
    private const IMG = [
        'work' => [
            '1497366216548-37526070297c',
            '1497366811353-6870744d04b2',
            '1542744173-8e7e53415bb0',
            '1568992687947-868a62a9f521',
            '1521737711867-e3b97375f902',
            '1504384308090-c894fdcc538d',
            '1560264280-88b68371db39',
            '1486312338219-ce68d2c6f44d',
            '1521791136064-7986c2920216',
            '1560472354-b33ff0c44a43',
            '1516321318423-f06f85e504b3',
            '1600880292203-757bb62b4baf',
        ],
        'people' => [
            '1500648767791-00dcc994a43e',
            '1494790108377-be9c29b29330',
            '1507003211169-0a1dd7228f2d',
            '1438761681033-6461ffad8d80',
            '1633332755192-727a05c4013d',
            '1573496359142-b8d87734a5a2',
        ],
    ];

    /** Hash de 32 bits sobre as unidades UTF-16 — igual ao `charCodeAt` do JS. */
    private static function imgHash(string $s): int
    {
        $h = 0;
        foreach (mb_str_split($s, 1, 'UTF-8') as $ch) {
            $h = ($h * 31 + mb_ord($ch, 'UTF-8')) % 4294967296;
        }

        return $h;
    }

    private static function imgCategory(string $seed): string
    {
        $s = mb_strtolower($seed, 'UTF-8');
        if (preg_match('/author|avatar|member|people|person|profile|staff|team|user|contato/', $s)) {
            return 'people';
        }

        return 'work';
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** URL determinística por seed — capas de formulário/modelo e avatares. */
    public static function image(string $seed, int $w = 960, int $h = 640): string
    {
        $ids = self::IMG[self::imgCategory($seed)];

        return self::unsplash($ids[self::imgHash('sv-'.$seed) % count($ids)], $w, $h);
    }

    private static function avatar(string $seed): string
    {
        $ids = self::IMG['people'];

        return self::unsplash($ids[self::imgHash('sv-av-'.$seed) % count($ids)], 120, 120);
    }

    // =====================================================================
    // Datas
    // =====================================================================

    private static function nowLocal(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now', new \DateTimeZone(date_default_timezone_get()));
    }

    /** ISO em UTC com milissegundos — o mesmo formato do `Date#toISOString`. */
    private static function iso(\DateTimeInterface $d): string
    {
        return (new \DateTimeImmutable('@'.$d->getTimestamp()))
            ->setTimezone(new \DateTimeZone('UTC'))
            ->format('Y-m-d\TH:i:s').'.000Z';
    }

    private static function daysAgo(int $days, int $hour = 10): string
    {
        $d = self::nowLocal()->setTime($hour, 0, 0);
        $d = $days >= 0 ? $d->modify('-'.$days.' days') : $d->modify('+'.abs($days).' days');

        return self::iso($d);
    }

    private static function daysAhead(int $days, int $hour = 18): string
    {
        return self::daysAgo(-$days, $hour);
    }

    private static function dateOnly(int $days): string
    {
        return substr(self::daysAgo($days), 0, 10);
    }

    // =====================================================================
    // PRNG determinístico — mulberry32 com aritmética de 32 bits
    // =====================================================================

    private const MASK32 = 0xFFFFFFFF;

    /** Multiplicação de 32 bits sem estouro (equivalente a `Math.imul`). */
    private static function imul(int $a, int $b): int
    {
        $a &= self::MASK32;
        $b &= self::MASK32;
        $ah = ($a >> 16) & 0xFFFF;
        $al = $a & 0xFFFF;
        $bh = ($b >> 16) & 0xFFFF;
        $bl = $b & 0xFFFF;

        return (($al * $bl) + ((($ah * $bl + $al * $bh) & 0xFFFF) << 16)) & self::MASK32;
    }

    /** Estado do PRNG; `rand()` avança e devolve um float em [0, 1). */
    private static int $prng = 0;

    private static function seedPrng(int $seed): void
    {
        self::$prng = $seed & self::MASK32;
    }

    private static function rand(): float
    {
        $a = self::$prng = (self::$prng + 0x6D2B79F5) & self::MASK32;
        $t = self::imul($a ^ ($a >> 15), 1 | $a);
        $t = (($t + self::imul($t ^ ($t >> 7), 61 | $t)) & self::MASK32) ^ $t;

        return (($t ^ ($t >> 14)) & self::MASK32) / 4294967296;
    }

    /** @param array<int,mixed> $list */
    private static function pick(array $list): mixed
    {
        return $list[(int) floor(self::rand() * count($list)) % count($list)];
    }

    /**
     * Sorteio com pesos — mantém os gráficos com forma, não achatados.
     *
     * @param array<int,float|int> $weights
     */
    private static function weightedIndex(array $weights): int
    {
        $total = array_sum($weights);
        $n = self::rand() * $total;
        foreach ($weights as $i => $w) {
            $n -= $w;
            if ($n <= 0) {
                return $i;
            }
        }

        return count($weights) - 1;
    }

    // =====================================================================
    // Construtor de perguntas
    // =====================================================================

    /** @return array<int,array{id:string,label:string}> */
    private static function mkChoices(string $questionId, array $labels): array
    {
        $out = [];
        foreach ($labels as $i => $label) {
            $out[] = ['id' => $questionId.'-o'.($i + 1), 'label' => $label];
        }

        return $out;
    }

    /**
     * @param  array<int,array<string,mixed>>  $list
     * @return array<int,array<string,mixed>>
     */
    private static function buildQuestions(array $list): array
    {
        $out = [];
        foreach ($list as $index => $q) {
            $out[] = [
                'id' => $q['id'],
                'type' => $q['type'],
                'title' => $q['title'],
                'help' => $q['help'] ?? '',
                'required' => $q['required'] ?? false,
                'choices' => isset($q['choices']) ? self::mkChoices($q['id'], $q['choices']) : [],
                'min' => $q['min'] ?? null,
                'max' => $q['max'] ?? null,
                'rows' => $q['rows'] ?? [],
                'columns' => $q['columns'] ?? [],
                'order' => $index,
            ];
        }

        return $out;
    }

    // =====================================================================
    // Formulários
    // =====================================================================

    /** @return array<int,array<string,mixed>> */
    private static function surveyDefs(): array
    {
        $s1 = self::buildQuestions([
            ['id' => 's1q1', 'type' => 'nps', 'title' => 'De 0 a 10, o quanto você recomendaria nosso atendimento a um colega?', 'help' => '0 é "de jeito nenhum" e 10 é "com certeza".', 'required' => true],
            ['id' => 's1q2', 'type' => 'escala', 'title' => 'Como você avalia a rapidez da resposta?', 'help' => '1 é muito lento, 5 é muito rápido.', 'required' => true, 'min' => 1, 'max' => 5],
            ['id' => 's1q3', 'type' => 'escolha-unica', 'title' => 'Por qual canal você falou com a gente?', 'required' => true, 'choices' => ['Chat no site', 'E-mail', 'Telefone', 'WhatsApp']],
            ['id' => 's1q4', 'type' => 'multipla-escolha', 'title' => 'O que mais pesou na sua avaliação?', 'help' => 'Pode marcar mais de uma.', 'choices' => ['Rapidez', 'Clareza da resposta', 'Educação da equipe', 'Problema resolvido', 'Acompanhamento depois']],
            ['id' => 's1q5', 'type' => 'escolha-unica', 'title' => 'Seu problema foi resolvido?', 'required' => true, 'choices' => ['Sim, na primeira conversa', 'Sim, depois de algumas trocas', 'Não foi resolvido']],
            ['id' => 's1q6', 'type' => 'texto-longo', 'title' => 'O que poderíamos ter feito melhor?', 'help' => 'Esta pergunta aparece só para quem não teve o problema resolvido.'],
            ['id' => 's1q7', 'type' => 'matriz', 'title' => 'Como você avalia cada ponto?', 'required' => true, 'rows' => ['Atendimento', 'Produto', 'Preço', 'Prazo de entrega'], 'columns' => ['Ruim', 'Regular', 'Bom', 'Ótimo']],
            ['id' => 's1q8', 'type' => 'email', 'title' => 'Quer retorno? Deixe o seu e-mail', 'help' => 'Só usamos para responder este contato.'],
            ['id' => 's1q9', 'type' => 'texto-curto', 'title' => 'Resuma a sua experiência em uma frase'],
        ]);

        $s1logic = [
            ['id' => 's1r1', 'questionId' => 's1q1', 'operator' => 'maior', 'value' => '8', 'action' => 'pular-para', 'targetId' => 's1q7'],
            ['id' => 's1r2', 'questionId' => 's1q5', 'operator' => 'igual', 'value' => 'Não foi resolvido', 'action' => 'mostrar', 'targetId' => 's1q6'],
            ['id' => 's1r3', 'questionId' => 's1q3', 'operator' => 'igual', 'value' => 'Telefone', 'action' => 'esconder', 'targetId' => 's1q8'],
        ];

        $s2 = self::buildQuestions([
            ['id' => 's2q1', 'type' => 'numero', 'title' => 'Qual é a sua idade?', 'required' => true, 'min' => 16, 'max' => 90],
            ['id' => 's2q2', 'type' => 'escolha-unica', 'title' => 'Com que frequência você compra pela internet?', 'required' => true, 'choices' => ['Toda semana', 'Algumas vezes por mês', 'Uma vez por mês', 'Raramente']],
            ['id' => 's2q3', 'type' => 'multipla-escolha', 'title' => 'Quais categorias você comprou nos últimos seis meses?', 'help' => 'Pode marcar quantas quiser.', 'choices' => ['Eletrônicos', 'Moda', 'Casa e decoração', 'Alimentos', 'Livros', 'Beleza', 'Esportes']],
            ['id' => 's2q4', 'type' => 'escala', 'title' => 'Qual a importância do frete grátis na sua decisão?', 'help' => '1 é irrelevante, 10 é decisivo.', 'required' => true, 'min' => 1, 'max' => 10],
            ['id' => 's2q5', 'type' => 'data', 'title' => 'Quando foi a sua última compra online?'],
            ['id' => 's2q6', 'type' => 'texto-curto', 'title' => 'Em qual loja você comprou o último eletrônico?', 'help' => 'Aparece só para quem marcou eletrônicos.'],
            ['id' => 's2q7', 'type' => 'matriz', 'title' => 'O quanto cada fator pesa na escolha da loja?', 'required' => true, 'rows' => ['Preço', 'Prazo de entrega', 'Atendimento', 'Variedade'], 'columns' => ['Nada importante', 'Pouco importante', 'Importante', 'Decisivo']],
            ['id' => 's2q8', 'type' => 'texto-longo', 'title' => 'O que faz você abandonar um carrinho?', 'required' => true],
            ['id' => 's2q9', 'type' => 'nps', 'title' => 'O quanto você recomendaria comprar online para quem nunca comprou?', 'required' => true],
        ]);

        $s2logic = [
            ['id' => 's2r1', 'questionId' => 's2q2', 'operator' => 'igual', 'value' => 'Raramente', 'action' => 'pular-para', 'targetId' => 's2q8'],
            ['id' => 's2r2', 'questionId' => 's2q3', 'operator' => 'contem', 'value' => 'Eletrônicos', 'action' => 'mostrar', 'targetId' => 's2q6'],
            ['id' => 's2r3', 'questionId' => 's2q1', 'operator' => 'menor', 'value' => '18', 'action' => 'esconder', 'targetId' => 's2q5'],
        ];

        $s3 = self::buildQuestions([
            ['id' => 's3q1', 'type' => 'texto-curto', 'title' => 'Nome completo', 'required' => true],
            ['id' => 's3q2', 'type' => 'email', 'title' => 'E-mail para receber o ingresso', 'help' => 'Confira com calma: o ingresso vai só para este endereço.', 'required' => true],
            ['id' => 's3q3', 'type' => 'escolha-unica', 'title' => 'Como você pretende participar?', 'required' => true, 'choices' => ['Presencial em São Paulo', 'Online ao vivo', 'Só quero a gravação']],
            ['id' => 's3q4', 'type' => 'data', 'title' => 'Em qual dia você chega?', 'help' => 'Aparece só para quem escolheu participar presencialmente.', 'required' => true],
            ['id' => 's3q5', 'type' => 'multipla-escolha', 'title' => 'Quais oficinas te interessam?', 'choices' => ['Descoberta de produto', 'Pesquisa com usuários', 'Métricas e experimentos', 'Design de serviço', 'Gestão de backlog']],
            ['id' => 's3q6', 'type' => 'numero', 'title' => 'Quantos acompanhantes?', 'min' => 0, 'max' => 4],
            ['id' => 's3q7', 'type' => 'texto-longo', 'title' => 'Alguma restrição alimentar ou de acessibilidade?'],
            ['id' => 's3q8', 'type' => 'escala', 'title' => 'Qual a sua expectativa para o encontro?', 'required' => true, 'min' => 1, 'max' => 5],
            ['id' => 's3q9', 'type' => 'texto-curto', 'title' => 'Empresa onde você trabalha'],
        ]);

        $s3logic = [
            ['id' => 's3r1', 'questionId' => 's3q3', 'operator' => 'igual', 'value' => 'Presencial em São Paulo', 'action' => 'mostrar', 'targetId' => 's3q4'],
            ['id' => 's3r2', 'questionId' => 's3q3', 'operator' => 'igual', 'value' => 'Só quero a gravação', 'action' => 'pular-para', 'targetId' => 's3q8'],
            ['id' => 's3r3', 'questionId' => 's3q3', 'operator' => 'diferente', 'value' => 'Presencial em São Paulo', 'action' => 'esconder', 'targetId' => 's3q6'],
        ];

        $s4 = self::buildQuestions([
            ['id' => 's4q1', 'type' => 'escolha-unica', 'title' => 'Em qual área você trabalha?', 'required' => true, 'choices' => ['Produto', 'Engenharia', 'Vendas', 'Suporte', 'Pessoas e Cultura', 'Financeiro']],
            ['id' => 's4q2', 'type' => 'nps', 'title' => 'De 0 a 10, o quanto você recomendaria a empresa como lugar para trabalhar?', 'required' => true],
            ['id' => 's4q3', 'type' => 'matriz', 'title' => 'O quanto você concorda com cada frase?', 'required' => true, 'rows' => ['A carga de trabalho é justa', 'Tenho autonomia', 'Sou reconhecido', 'A liderança comunica bem', 'As ferramentas ajudam'], 'columns' => ['Discordo', 'Neutro', 'Concordo', 'Concordo muito']],
            ['id' => 's4q4', 'type' => 'escala', 'title' => 'Como você avalia o equilíbrio entre trabalho e vida pessoal?', 'required' => true, 'min' => 1, 'max' => 5],
            ['id' => 's4q5', 'type' => 'multipla-escolha', 'title' => 'O que mais ajudaria no seu dia a dia?', 'choices' => ['Menos reuniões', 'Metas mais claras', 'Mais autonomia', 'Plano de carreira', 'Melhores ferramentas', 'Horário flexível']],
            ['id' => 's4q6', 'type' => 'texto-longo', 'title' => 'O que a liderança deveria começar a fazer?'],
            ['id' => 's4q7', 'type' => 'texto-longo', 'title' => 'O que a liderança deveria parar de fazer?', 'help' => 'Aparece para quem deu nota abaixo de 7.'],
            ['id' => 's4q8', 'type' => 'numero', 'title' => 'Há quantos meses você está no time?', 'required' => true, 'min' => 0, 'max' => 96],
            ['id' => 's4q9', 'type' => 'escolha-unica', 'title' => 'Você se vê aqui daqui a um ano?', 'required' => true, 'choices' => ['Com certeza', 'Provavelmente', 'Não sei', 'Provavelmente não']],
        ]);

        $s4logic = [
            ['id' => 's4r1', 'questionId' => 's4q2', 'operator' => 'menor', 'value' => '7', 'action' => 'mostrar', 'targetId' => 's4q7'],
            ['id' => 's4r2', 'questionId' => 's4q8', 'operator' => 'menor', 'value' => '3', 'action' => 'esconder', 'targetId' => 's4q3'],
        ];

        $s5 = self::buildQuestions([
            ['id' => 's5q1', 'type' => 'escolha-unica', 'title' => 'Você já usou uma ferramenta de formulários paga?', 'required' => true, 'choices' => ['Sim, uso hoje', 'Já usei, não uso mais', 'Nunca usei']],
            ['id' => 's5q2', 'type' => 'texto-curto', 'title' => 'Qual ferramenta?', 'help' => 'Aparece para quem já usou alguma.'],
            ['id' => 's5q3', 'type' => 'escala', 'title' => 'O quanto a proposta acima resolve o seu problema?', 'required' => true, 'min' => 1, 'max' => 7],
            ['id' => 's5q4', 'type' => 'numero', 'title' => 'Quanto você pagaria por mês, em reais?', 'help' => 'Um número inteiro, sem centavos.', 'min' => 0, 'max' => 500],
            ['id' => 's5q5', 'type' => 'multipla-escolha', 'title' => 'Quais recursos você usaria de verdade?', 'choices' => ['Lógica condicional', 'Relatórios automáticos', 'Integração com planilha', 'Marca própria', 'Assinatura eletrônica', 'Pagamento dentro do formulário']],
            ['id' => 's5q6', 'type' => 'nps', 'title' => 'O quanto você recomendaria essa ideia a um colega?', 'required' => true],
            ['id' => 's5q7', 'type' => 'texto-longo', 'title' => 'O que falta nessa proposta?'],
            ['id' => 's5q8', 'type' => 'data', 'title' => 'A partir de quando isso seria útil para você?'],
            ['id' => 's5q9', 'type' => 'email', 'title' => 'Quer participar do teste fechado? Deixe o seu e-mail'],
        ]);

        $s5logic = [
            ['id' => 's5r1', 'questionId' => 's5q1', 'operator' => 'diferente', 'value' => 'Nunca usei', 'action' => 'mostrar', 'targetId' => 's5q2'],
            ['id' => 's5r2', 'questionId' => 's5q3', 'operator' => 'menor', 'value' => '4', 'action' => 'pular-para', 'targetId' => 's5q7'],
        ];

        $s6 = self::buildQuestions([
            ['id' => 's6q1', 'type' => 'escala', 'title' => 'Como você avalia o workshop no geral?', 'required' => true, 'min' => 1, 'max' => 5],
            ['id' => 's6q2', 'type' => 'escolha-unica', 'title' => 'O conteúdo atendeu à sua expectativa?', 'required' => true, 'choices' => ['Superou', 'Atendeu', 'Ficou abaixo']],
            ['id' => 's6q3', 'type' => 'multipla-escolha', 'title' => 'Quais partes foram mais úteis?', 'choices' => ['Abertura', 'Estudo de caso', 'Prática guiada', 'Perguntas e respostas', 'Material de apoio']],
            ['id' => 's6q4', 'type' => 'matriz', 'title' => 'Dê uma nota para cada aspecto', 'required' => true, 'rows' => ['Conteúdo', 'Facilitação', 'Ritmo', 'Material'], 'columns' => ['Fraco', 'Regular', 'Bom', 'Excelente']],
            ['id' => 's6q5', 'type' => 'texto-longo', 'title' => 'O que faltou no workshop?', 'help' => 'Aparece para quem achou abaixo do esperado.'],
            ['id' => 's6q6', 'type' => 'nps', 'title' => 'O quanto você recomendaria este workshop?', 'required' => true],
            ['id' => 's6q7', 'type' => 'texto-curto', 'title' => 'Um tema que você gostaria na próxima edição'],
            ['id' => 's6q8', 'type' => 'email', 'title' => 'E-mail para receber o certificado', 'required' => true],
            ['id' => 's6q9', 'type' => 'data', 'title' => 'Em qual turma você participou?'],
        ]);

        $s6logic = [
            ['id' => 's6r1', 'questionId' => 's6q2', 'operator' => 'igual', 'value' => 'Ficou abaixo', 'action' => 'mostrar', 'targetId' => 's6q5'],
            ['id' => 's6r2', 'questionId' => 's6q1', 'operator' => 'maior', 'value' => '4', 'action' => 'pular-para', 'targetId' => 's6q6'],
        ];

        return [
            [
                'id' => 1,
                'slug' => 'satisfacao-atendimento',
                'title' => 'Satisfação com o atendimento',
                'description' => 'Enviada logo depois de cada conversa com o suporte. Mede a nota de recomendação, a rapidez e o que mais pesou na experiência.',
                'status' => 'publicado',
                'coverSeed' => 'atendimento',
                'color' => '#465fff',
                'questions' => $s1,
                'logic' => $s1logic,
                'thankYou' => 'Obrigado! A sua resposta vai direto para quem atendeu você.',
                'createdAt' => self::daysAgo(120),
                'publishedAt' => self::daysAgo(96),
                'closesAt' => null,
                'views' => 1284,
            ],
            [
                'id' => 2,
                'slug' => 'habitos-compra-online',
                'title' => 'Hábitos de compra online 2026',
                'description' => 'Pesquisa de mercado com o público geral: frequência de compra, categorias, peso do frete e o que trava a finalização.',
                'status' => 'publicado',
                'coverSeed' => 'mercado',
                'color' => '#12b76a',
                'questions' => $s2,
                'logic' => $s2logic,
                'thankYou' => 'Resposta registrada. O relatório consolidado sai no fim do trimestre.',
                'createdAt' => self::daysAgo(80),
                'publishedAt' => self::daysAgo(72),
                'closesAt' => self::daysAhead(30),
                'views' => 2130,
            ],
            [
                'id' => 3,
                'slug' => 'encontro-produto-2026',
                'title' => 'Inscrição no Encontro de Produto 2026',
                'description' => 'Formulário de inscrição com trilha presencial ou online, escolha de oficinas e dados para emitir o ingresso.',
                'status' => 'publicado',
                'coverSeed' => 'evento',
                'color' => '#f79009',
                'questions' => $s3,
                'logic' => $s3logic,
                'thankYou' => 'Inscrição confirmada! O ingresso chega por e-mail em até 24 horas.',
                'createdAt' => self::daysAgo(48),
                'publishedAt' => self::daysAgo(40),
                'closesAt' => self::daysAhead(12),
                'views' => 906,
            ],
            [
                'id' => 4,
                'slug' => 'clima-interno-2026',
                'title' => 'Clima interno — 2º semestre',
                'description' => 'Pesquisa anônima com o time: eNPS, equilíbrio entre trabalho e vida pessoal e o que a liderança deveria mudar.',
                'status' => 'publicado',
                'coverSeed' => 'time',
                'color' => '#0ba5ec',
                'questions' => $s4,
                'logic' => $s4logic,
                'thankYou' => 'Obrigado pela franqueza. As respostas são lidas sem identificação.',
                'createdAt' => self::daysAgo(30),
                'publishedAt' => self::daysAgo(21),
                'closesAt' => self::daysAhead(6),
                'views' => 214,
            ],
            [
                'id' => 5,
                'slug' => 'conceito-assinatura-pro',
                'title' => 'Teste de conceito: assinatura Pro',
                'description' => 'Rascunho em construção. Valida disposição a pagar e quais recursos justificam a assinatura antes de a gente escrever uma linha de código.',
                'status' => 'rascunho',
                'coverSeed' => 'conceito',
                'color' => '#7592ff',
                'questions' => $s5,
                'logic' => $s5logic,
                'thankYou' => 'Obrigado! Se você deixou o e-mail, entramos em contato antes do teste fechado.',
                'createdAt' => self::daysAgo(9),
                'publishedAt' => '',
                'closesAt' => null,
                'views' => 0,
            ],
            [
                'id' => 6,
                'slug' => 'workshop-onboarding',
                'title' => 'Avaliação do Workshop de Onboarding',
                'description' => 'Formulário encerrado da última turma. Serve de referência para comparar as notas da próxima edição.',
                'status' => 'encerrado',
                'coverSeed' => 'workshop',
                'color' => '#f04438',
                'questions' => $s6,
                'logic' => $s6logic,
                'thankYou' => 'Avaliação recebida. O certificado chega por e-mail em até três dias úteis.',
                'createdAt' => self::daysAgo(140),
                'publishedAt' => self::daysAgo(132),
                'closesAt' => self::daysAgo(28),
                'views' => 318,
            ],
        ];
    }

    // =====================================================================
    // Contatos
    // =====================================================================

    private const CONTACT_SEED = [
        ['Helena Prado', 'helena.prado@nortelab.com.br', ['cliente', 'promotor']],
        ['Rafael Nunes', 'rafael.nunes@vialumen.com', ['cliente']],
        ['Marina Alves', 'marina.alves@estudiocinza.com.br', ['cliente', 'detrator']],
        ['Caio Ferraz', 'caio.ferraz@pontocerto.com.br', ['prospecto']],
        ['Júlia Sampaio', 'julia.sampaio@casaverde.com.br', ['cliente', 'promotor']],
        ['Bruno Tavares', 'bruno.tavares@meridianoapp.com', ['evento']],
        ['Larissa Coelho', 'larissa.coelho@fluxopago.com.br', ['cliente']],
        ['Diego Moraes', 'diego.moraes@alcanceweb.com.br', ['prospecto', 'evento']],
        ['Patrícia Lemos', 'patricia.lemos@bemviverclinica.com', ['cliente']],
        ['Thiago Barreto', 'thiago.barreto@rotasul.com.br', ['cliente', 'promotor']],
        ['Camila Duarte', 'camila.duarte@officinadigital.com', ['evento']],
        ['Vinícius Rocha', 'vinicius.rocha@vetorcinco.com.br', ['prospecto']],
        ['Aline Figueiredo', 'aline.figueiredo@lumeeditora.com.br', ['cliente']],
        ['Gustavo Pinheiro', 'gustavo.pinheiro@trilhaverde.com', ['cliente', 'detrator']],
        ['Renata Salles', 'renata.salles@auroralabs.com.br', ['evento', 'promotor']],
        ['Eduardo Campos', 'eduardo.campos@praticofood.com.br', ['cliente']],
        ['Beatriz Andrade', 'beatriz.andrade@nuvemclara.com', ['prospecto']],
        ['Felipe Aragão', 'felipe.aragao@sextaseis.com.br', ['cliente']],
        ['Tatiane Ribeiro', 'tatiane.ribeiro@pontualcob.com.br', ['cliente', 'promotor']],
        ['Otávio Mendes', 'otavio.mendes@circuitolab.com.br', ['evento']],
    ];

    // =====================================================================
    // Textos livres por pergunta — alimentam a nuvem de termos frequentes
    // =====================================================================

    private const TEXT_POOLS = [
        's1q6' => [
            'A resposta demorou dois dias e ninguém avisou que estava em análise.',
            'Precisei repetir o problema para três pessoas diferentes.',
            'O atendente foi educado, mas não tinha acesso ao meu pedido.',
            'Faltou um retorno depois que o chamado foi fechado.',
            'A solução proposta não resolveu e o chamado foi fechado assim mesmo.',
            'Queria um canal por telefone para problema urgente.',
            'O prazo prometido não foi cumprido e ninguém avisou.',
            'Faltou clareza sobre o que eu precisava enviar.',
        ],
        's1q9' => [
            'Atendimento rápido e resolveu de primeira.',
            'Boa vontade, mas demorou.',
            'Resolveram o problema com clareza.',
            'Atendimento educado e eficiente.',
            'Demorou, mas resolveu.',
            'Precisei insistir bastante.',
            'Excelente, sem enrolação.',
            'Faltou acompanhamento depois.',
        ],
        's2q6' => [
            'Loja Ponto Certo',
            'Magazine Aurora',
            'TecnoSul',
            'Casa e Cia',
            'Mercado Meridiano',
            'Vitrine Digital',
            'Eletro Vetor',
        ],
        's2q8' => [
            'Frete caro demais na hora de fechar o pedido.',
            'Prazo de entrega muito longo para o meu endereço.',
            'O site pediu cadastro completo antes de mostrar o valor do frete.',
            'Cupom não funcionou e desisti da compra.',
            'Faltou opção de pagamento em pix.',
            'A página travou no pagamento e perdi o carrinho.',
            'O valor final ficou bem acima do anunciado.',
            'Não achei a política de troca antes de finalizar.',
            'Frete grátis só a partir de um valor alto demais.',
        ],
        's3q1' => [
            'Ana Clara Bonfim',
            'Marcos Vinícius Teles',
            'Priscila Antunes',
            'Rodrigo Barbosa',
            'Letícia Maranhão',
            'Fernando Quintela',
            'Sabrina Peixoto',
            'Henrique Vasques',
        ],
        's3q7' => [
            'Sou vegetariano, sem restrição de acessibilidade.',
            'Preciso de acesso para cadeira de rodas nas salas.',
            'Intolerância a lactose.',
            'Sem restrição alimentar.',
            'Alergia a frutos do mar.',
            'Preciso de legenda nas gravações.',
            'Prefiro opção sem glúten no almoço.',
        ],
        's3q9' => [
            'Nortelab',
            'Via Lumen',
            'Estúdio Cinza',
            'Ponto Certo',
            'Casa Verde',
            'Meridiano',
            'Fluxo Pago',
            'Alcance Web',
        ],
        's4q6' => [
            'Compartilhar as metas do trimestre antes de cobrar resultado.',
            'Dar retorno individual com mais frequência.',
            'Explicar as decisões de prioridade para o time todo.',
            'Reconhecer publicamente quem entrega bem.',
            'Definir um plano de carreira claro.',
            'Conversar com o time antes de mudar a prioridade.',
        ],
        's4q7' => [
            'Marcar reunião de alinhamento em cima da hora.',
            'Mudar a prioridade no meio da semana.',
            'Cobrar prazo sem discutir o escopo.',
            'Aprovar projeto sem time disponível.',
            'Deixar decisão importante só no chat.',
            'Convocar reunião longa sem pauta.',
        ],
        's5q2' => ['Typeform', 'Google Forms', 'SurveyMonkey', 'Jotform', 'Formulário próprio'],
        's5q7' => [
            'Falta integração com a planilha que o time já usa.',
            'Precisa de relatório por período comparando meses.',
            'Sem marca própria não dá para mandar para cliente.',
            'Falta pagamento dentro do formulário.',
        ],
        's6q5' => [
            'Faltou mais tempo na prática guiada.',
            'O estudo de caso ficou distante da nossa realidade.',
            'Material de apoio chegou depois da aula.',
            'Faltou um roteiro para levar de volta para o time.',
        ],
        's6q7' => [
            'Pesquisa com usuários na prática',
            'Métricas de produto',
            'Facilitação de workshops',
            'Escrita para produto',
            'Discovery contínuo',
            'Priorização de backlog',
        ],
    ];

    private const GENERIC_TEXT = [
        'Resposta registrada durante a demonstração.',
        'Nada a acrescentar por enquanto.',
        'Está bom do jeito que está.',
    ];

    private const EMAIL_DOMAINS = ['nortelab.com.br', 'vialumen.com', 'meridianoapp.com', 'casaverde.com.br', 'alcanceweb.com.br'];

    private const FIRST_NAMES = ['ana', 'bruno', 'carla', 'diego', 'elisa', 'felipe', 'gabriela', 'henrique', 'isabel', 'joao'];

    private const LAST_NAMES = ['souza', 'lima', 'castro', 'monteiro', 'freitas', 'braga', 'pires', 'rocha'];

    // =====================================================================
    // Motor de lógica condicional (espelha data/query.ts)
    // =====================================================================

    /**
     * @param  array<int,array<string,mixed>>  $questions
     * @return array<int,array<string,mixed>>
     */
    private static function ordered(array $questions): array
    {
        usort($questions, fn ($a, $b) => $a['order'] <=> $b['order']);

        return $questions;
    }

    private static function norm(string $v): string
    {
        if (class_exists(\Normalizer::class)) {
            $v = \Normalizer::normalize($v, \Normalizer::FORM_D) ?: $v;
            $v = preg_replace('/\p{Mn}+/u', '', $v) ?? $v;
        }

        return mb_strtolower(trim($v), 'UTF-8');
    }

    /** Texto legível de qualquer valor de resposta. */
    public static function answerToText(mixed $value): string
    {
        if ($value === null) {
            return '';
        }
        if (is_array($value)) {
            if (array_is_list($value)) {
                return implode(', ', array_map('strval', $value));
            }
            $parts = [];
            foreach ($value as $row => $col) {
                $parts[] = $row.': '.$col;
            }

            return implode(' | ', $parts);
        }
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        return (string) $value;
    }

    /** @param array<string,mixed> $answers */
    private static function ruleMatches(array $rule, array $answers): bool
    {
        $value = $answers[$rule['questionId']] ?? null;
        if ($value === null || $value === '' || (is_array($value) && array_is_list($value) && count($value) === 0)) {
            return false;
        }

        $text = self::answerToText($value);
        $target = (string) $rule['value'];
        $isList = is_array($value) && array_is_list($value);

        switch ($rule['operator']) {
            case 'igual':
                if ($isList) {
                    foreach ($value as $v) {
                        if (self::norm((string) $v) === self::norm($target)) {
                            return true;
                        }
                    }

                    return false;
                }

                return self::norm($text) === self::norm($target);
            case 'diferente':
                if ($isList) {
                    foreach ($value as $v) {
                        if (self::norm((string) $v) === self::norm($target)) {
                            return false;
                        }
                    }

                    return true;
                }

                return self::norm($text) !== self::norm($target);
            case 'maior':
            case 'menor':
                $a = is_numeric($value) ? (float) $value : (is_array($value) ? NAN : (is_numeric($text) ? (float) $text : NAN));
                $b = is_numeric($target) ? (float) $target : NAN;
                if (is_nan($a) || is_nan($b)) {
                    return false;
                }

                return $rule['operator'] === 'maior' ? $a > $b : $a < $b;
            case 'contem':
                return str_contains(self::norm($text), self::norm($target));
            default:
                return false;
        }
    }

    /**
     * @param  array<string,mixed>  $survey
     * @param  array<string,mixed>  $answers
     */
    private static function isHiddenQuestion(array $survey, string $questionId, array $answers): bool
    {
        $rules = array_values(array_filter($survey['logic'], fn ($r) => $r['targetId'] === $questionId));
        foreach ($rules as $r) {
            if ($r['action'] === 'esconder' && self::ruleMatches($r, $answers)) {
                return true;
            }
        }
        $show = array_values(array_filter($rules, fn ($r) => $r['action'] === 'mostrar'));
        if (count($show) > 0) {
            foreach ($show as $r) {
                if (self::ruleMatches($r, $answers)) {
                    return false;
                }
            }

            return true;
        }

        return false;
    }

    /** @param array<int,array<string,mixed>> $qs */
    private static function skipHidden(array $survey, int $from, array $answers, array $qs): int
    {
        $i = $from;
        while ($i < count($qs) && self::isHiddenQuestion($survey, $qs[$i]['id'], $answers)) {
            $i++;
        }

        return $i;
    }

    private static function firstQuestionIndex(array $survey, array $answers): int
    {
        return self::skipHidden($survey, 0, $answers, self::ordered($survey['questions']));
    }

    private static function nextQuestionIndex(array $survey, int $index, array $answers): int
    {
        $qs = self::ordered($survey['questions']);
        $current = $qs[$index] ?? null;
        if ($current) {
            foreach ($survey['logic'] as $r) {
                if ($r['action'] === 'pular-para' && $r['questionId'] === $current['id'] && self::ruleMatches($r, $answers)) {
                    $target = -1;
                    foreach ($qs as $k => $q) {
                        if ($q['id'] === $r['targetId']) {
                            $target = $k;
                            break;
                        }
                    }
                    if ($target > $index) {
                        return self::skipHidden($survey, $target, $answers, $qs);
                    }
                    break;
                }
            }
        }

        return self::skipHidden($survey, $index + 1, $answers, $qs);
    }

    // =====================================================================
    // Geração das respostas
    // =====================================================================

    /** Pesos deterministas por pergunta — cada gráfico ganha uma forma própria. */
    private static function choiceWeights(array $question, int $size): array
    {
        $base = self::imgHash($question['id']);
        // O `>>` do JS opera sobre int32 com sinal; espelhamos a conversão.
        $signed = $base >= 2147483648 ? $base - 4294967296 : $base;
        $out = [];
        for ($i = 0; $i < $size; $i++) {
            $rotated = ($i + ($base % $size)) % $size;
            $out[] = 10 + (($signed >> ($rotated % 8)) % 7) * 4 + ($size - $rotated) * 3;
        }

        return $out;
    }

    private static function answerFor(array $question): mixed
    {
        if (! $question['required'] && self::rand() < 0.14) {
            return null;
        }

        switch ($question['type']) {
            case 'nps':
                return self::weightedIndex([1, 1, 1, 2, 2, 4, 6, 10, 14, 18, 16]);

            case 'escala':
                $min = $question['min'] ?? 1;
                $max = $question['max'] ?? 5;
                $size = $max - $min + 1;
                $weights = [];
                for ($i = 0; $i < $size; $i++) {
                    $weights[] = 2 + $i * $i * 0.9;
                }

                return $min + self::weightedIndex($weights);

            case 'numero':
                $min = $question['min'] ?? 0;
                $max = $question['max'] ?? 100;
                $span = $max - $min;
                $v = $min + (int) round(((self::rand() + self::rand() + self::rand()) / 3) * $span);

                return max($min, min($max, $v));

            case 'escolha-unica':
                if (count($question['choices']) === 0) {
                    return null;
                }

                return $question['choices'][self::weightedIndex(self::choiceWeights($question, count($question['choices'])))]['label'];

            case 'multipla-escolha':
                if (count($question['choices']) === 0) {
                    return null;
                }
                $weights = self::choiceWeights($question, count($question['choices']));
                $wanted = 1 + (int) floor(self::rand() * min(3, count($question['choices'])));
                $chosen = [];
                $guard = 0;
                while (count($chosen) < $wanted && $guard++ < 20) {
                    $label = $question['choices'][self::weightedIndex($weights)]['label'];
                    if (! in_array($label, $chosen, true)) {
                        $chosen[] = $label;
                    }
                }

                return $chosen;

            case 'matriz':
                $out = [];
                foreach ($question['rows'] as $row) {
                    $weights = [];
                    foreach ($question['columns'] as $i => $_) {
                        $weights[] = 2 + $i * $i * 1.2;
                    }
                    $out[$row] = $question['columns'][self::weightedIndex($weights)];
                }

                return $out;

            case 'data':
                return self::dateOnly((int) floor(self::rand() * 120) - 20);

            case 'email':
                $name = self::pick(self::FIRST_NAMES).'.'.self::pick(self::LAST_NAMES);

                return $name.'@'.self::pick(self::EMAIL_DOMAINS);

            default:
                $pool = self::TEXT_POOLS[$question['id']] ?? self::GENERIC_TEXT;

                return self::pick($pool);
        }
    }

    /** @return array<int,array{questionId:string,value:mixed}> */
    private static function generateAnswers(array $survey, bool $complete): array
    {
        $qs = self::ordered($survey['questions']);
        $map = [];
        $answers = [];

        // Abandono: quem não completa para em algum ponto do caminho.
        $stopAfter = $complete
            ? count($qs)
            : 1 + (int) floor(self::rand() * max(1, count($qs) - 3));

        $index = self::firstQuestionIndex($survey, $map);
        $seen = 0;
        $guard = 0;
        while ($index < count($qs) && $guard++ < 60) {
            $question = $qs[$index];
            if (! self::isHiddenQuestion($survey, $question['id'], $map)) {
                $value = self::answerFor($question);
                if ($value !== null) {
                    $map[$question['id']] = $value;
                    $answers[] = ['questionId' => $question['id'], 'value' => $value];
                }
                $seen++;
                if ($seen >= $stopAfter) {
                    break;
                }
            }
            $index = self::nextQuestionIndex($survey, $index, $map);
        }

        return $answers;
    }

    private const SOURCES = ['link', 'email', 'qr', 'incorporado'];

    private const PLANS = [
        ['surveyId' => 1, 'count' => 38, 'from' => 92, 'to' => 0, 'completedRate' => 0.87],
        ['surveyId' => 2, 'count' => 32, 'from' => 70, 'to' => 0, 'completedRate' => 0.79],
        ['surveyId' => 3, 'count' => 24, 'from' => 38, 'to' => 0, 'completedRate' => 0.92],
        ['surveyId' => 4, 'count' => 18, 'from' => 20, 'to' => 1, 'completedRate' => 0.83],
        ['surveyId' => 6, 'count' => 14, 'from' => 118, 'to' => 30, 'completedRate' => 0.93],
    ];

    /** @return array<int,array<string,mixed>> */
    private static function buildResponses(array $surveys): array
    {
        self::seedPrng(20260821);
        $out = [];
        $contactCount = count(self::CONTACT_SEED);

        foreach (self::PLANS as $plan) {
            $survey = null;
            foreach ($surveys as $s) {
                if ($s['id'] === $plan['surveyId']) {
                    $survey = $s;
                    break;
                }
            }

            for ($i = 0; $i < $plan['count']; $i++) {
                $complete = self::rand() < $plan['completedRate'];
                $answers = self::generateAnswers($survey, $complete);

                // Datas mais densas nos dias recentes.
                $bias = self::rand() ** 1.7;
                $day = (int) round($plan['to'] + $bias * ($plan['from'] - $plan['to']));
                $source = self::SOURCES[self::weightedIndex([48, 26, 14, 12])];
                // Curto-circuito igual ao do JS: só sorteia quando a origem não é e-mail.
                $withContact = $source === 'email' ? true : self::rand() < 0.45;
                $contactId = $withContact ? 1 + (int) floor(self::rand() * $contactCount) : null;

                $d = self::nowLocal()->modify('-'.$day.' days');
                $hour = 8 + (int) floor(self::rand() * 12);
                $minute = (int) floor(self::rand() * 60);
                $second = (int) floor(self::rand() * 60);
                $d = $d->setTime($hour, $minute, $second);

                $duration = 45
                    + (int) round(count($answers) * (14 + self::rand() * 46))
                    + (int) round(self::rand() * 90);

                $out[] = [
                    'id' => 0,
                    'surveyId' => $survey['id'],
                    'at' => self::iso($d),
                    'durationSec' => $duration,
                    'completed' => $complete,
                    'source' => $source,
                    'contactId' => $contactId,
                    'answers' => $answers,
                ];
            }
        }

        usort($out, fn ($a, $b) => strcmp($a['at'], $b['at']));
        foreach ($out as $i => $_) {
            $out[$i]['id'] = $i + 1;
        }

        return $out;
    }

    // =====================================================================
    // Modelos prontos
    // =====================================================================

    /** @return array<int,array<string,mixed>> */
    public static function templates(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'nps-relacional',
                'name' => 'NPS relacional',
                'objective' => 'Medir a lealdade da base com uma pergunta de nota e um porquê aberto.',
                'icon' => 'activity',
                'color' => '#465fff',
                'questions' => self::buildQuestions([
                    ['id' => 'm1q1', 'type' => 'nps', 'title' => 'De 0 a 10, o quanto você recomendaria a nossa empresa?', 'required' => true],
                    ['id' => 'm1q2', 'type' => 'texto-longo', 'title' => 'Qual o principal motivo da sua nota?', 'required' => true],
                    ['id' => 'm1q3', 'type' => 'escolha-unica', 'title' => 'Há quanto tempo você é cliente?', 'choices' => ['Menos de 3 meses', 'De 3 a 12 meses', 'De 1 a 3 anos', 'Mais de 3 anos']],
                    ['id' => 'm1q4', 'type' => 'multipla-escolha', 'title' => 'O que faria você aumentar a nota?', 'choices' => ['Preço', 'Suporte', 'Prazo', 'Recursos do produto', 'Facilidade de uso']],
                    ['id' => 'm1q5', 'type' => 'email', 'title' => 'Podemos responder por e-mail?'],
                ]),
            ],
            [
                'id' => 2,
                'slug' => 'satisfacao-pos-atendimento',
                'name' => 'Satisfação pós-atendimento',
                'objective' => 'Fechar cada chamado com nota, motivo e um espaço para o desabafo.',
                'icon' => 'message-circle',
                'color' => '#12b76a',
                'questions' => self::buildQuestions([
                    ['id' => 'm2q1', 'type' => 'escala', 'title' => 'Como você avalia o atendimento?', 'required' => true, 'min' => 1, 'max' => 5],
                    ['id' => 'm2q2', 'type' => 'escolha-unica', 'title' => 'Seu problema foi resolvido?', 'required' => true, 'choices' => ['Sim, na primeira conversa', 'Sim, depois de algumas trocas', 'Não foi resolvido']],
                    ['id' => 'm2q3', 'type' => 'escolha-unica', 'title' => 'Por qual canal você falou com a gente?', 'choices' => ['Chat no site', 'E-mail', 'Telefone', 'WhatsApp']],
                    ['id' => 'm2q4', 'type' => 'texto-longo', 'title' => 'O que poderíamos ter feito melhor?'],
                    ['id' => 'm2q5', 'type' => 'nps', 'title' => 'O quanto você recomendaria nosso suporte?', 'required' => true],
                    ['id' => 'm2q6', 'type' => 'email', 'title' => 'Deixe o seu e-mail para retorno'],
                ]),
            ],
            [
                'id' => 3,
                'slug' => 'inscricao-evento',
                'name' => 'Inscrição em evento',
                'objective' => 'Coletar dados do participante, trilha escolhida e restrições em uma tela por vez.',
                'icon' => 'calendar',
                'color' => '#f79009',
                'questions' => self::buildQuestions([
                    ['id' => 'm3q1', 'type' => 'texto-curto', 'title' => 'Nome completo', 'required' => true],
                    ['id' => 'm3q2', 'type' => 'email', 'title' => 'E-mail para o ingresso', 'required' => true],
                    ['id' => 'm3q3', 'type' => 'escolha-unica', 'title' => 'Como você pretende participar?', 'required' => true, 'choices' => ['Presencial', 'Online ao vivo', 'Só quero a gravação']],
                    ['id' => 'm3q4', 'type' => 'data', 'title' => 'Em qual dia você chega?'],
                    ['id' => 'm3q5', 'type' => 'multipla-escolha', 'title' => 'Quais oficinas te interessam?', 'choices' => ['Descoberta', 'Pesquisa', 'Métricas', 'Design de serviço']],
                    ['id' => 'm3q6', 'type' => 'numero', 'title' => 'Quantos acompanhantes?', 'min' => 0, 'max' => 4],
                    ['id' => 'm3q7', 'type' => 'texto-longo', 'title' => 'Restrição alimentar ou de acessibilidade'],
                ]),
            ],
            [
                'id' => 4,
                'slug' => 'pesquisa-de-mercado',
                'name' => 'Pesquisa de mercado',
                'objective' => 'Entender perfil, hábito de consumo e disposição a pagar antes de lançar.',
                'icon' => 'chart',
                'color' => '#0ba5ec',
                'questions' => self::buildQuestions([
                    ['id' => 'm4q1', 'type' => 'numero', 'title' => 'Qual é a sua idade?', 'required' => true, 'min' => 16, 'max' => 90],
                    ['id' => 'm4q2', 'type' => 'escolha-unica', 'title' => 'Com que frequência você compra nesta categoria?', 'required' => true, 'choices' => ['Toda semana', 'Algumas vezes por mês', 'Uma vez por mês', 'Raramente']],
                    ['id' => 'm4q3', 'type' => 'multipla-escolha', 'title' => 'Quais marcas você considera hoje?', 'choices' => ['Marca A', 'Marca B', 'Marca C', 'Outra', 'Nenhuma']],
                    ['id' => 'm4q4', 'type' => 'numero', 'title' => 'Quanto você pagaria por mês, em reais?', 'min' => 0, 'max' => 500],
                    ['id' => 'm4q5', 'type' => 'matriz', 'title' => 'O quanto cada fator pesa na sua escolha?', 'rows' => ['Preço', 'Qualidade', 'Marca', 'Prazo'], 'columns' => ['Nada importante', 'Pouco importante', 'Importante', 'Decisivo']],
                    ['id' => 'm4q6', 'type' => 'texto-longo', 'title' => 'O que falta no que existe hoje no mercado?'],
                    ['id' => 'm4q7', 'type' => 'nps', 'title' => 'O quanto você recomendaria a categoria a um amigo?'],
                ]),
            ],
            [
                'id' => 5,
                'slug' => 'feedback-interno',
                'name' => 'Feedback interno',
                'objective' => 'Ouvir o time com anonimato: eNPS, concordância por tema e dois campos abertos.',
                'icon' => 'users',
                'color' => '#7592ff',
                'questions' => self::buildQuestions([
                    ['id' => 'm5q1', 'type' => 'escolha-unica', 'title' => 'Em qual área você trabalha?', 'required' => true, 'choices' => ['Produto', 'Engenharia', 'Vendas', 'Suporte', 'Administrativo']],
                    ['id' => 'm5q2', 'type' => 'nps', 'title' => 'O quanto você recomendaria a empresa como lugar para trabalhar?', 'required' => true],
                    ['id' => 'm5q3', 'type' => 'matriz', 'title' => 'O quanto você concorda com cada frase?', 'rows' => ['Tenho autonomia', 'Sou reconhecido', 'A comunicação é clara'], 'columns' => ['Discordo', 'Neutro', 'Concordo', 'Concordo muito']],
                    ['id' => 'm5q4', 'type' => 'escala', 'title' => 'Como está o seu equilíbrio entre trabalho e vida pessoal?', 'min' => 1, 'max' => 5],
                    ['id' => 'm5q5', 'type' => 'texto-longo', 'title' => 'O que a liderança deveria começar a fazer?'],
                    ['id' => 'm5q6', 'type' => 'texto-longo', 'title' => 'O que a liderança deveria parar de fazer?'],
                ]),
            ],
        ];
    }

    // =====================================================================
    // Depoimentos e planos da página inicial
    // =====================================================================

    /** @return array<int,array<string,mixed>> */
    public static function testimonials(): array
    {
        return [
            ['id' => 1, 'name' => 'Helena Prado', 'role' => 'Pesquisa e Insights', 'avatar' => self::avatar('helena'), 'quoteKey' => 'one'],
            ['id' => 2, 'name' => 'Rafael Nunes', 'role' => 'Coordenação de Suporte', 'avatar' => self::avatar('rafael'), 'quoteKey' => 'two'],
            ['id' => 3, 'name' => 'Marina Alves', 'role' => 'Produto', 'avatar' => self::avatar('marina'), 'quoteKey' => 'three'],
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function plans(): array
    {
        return [
            ['id' => 'gratuito', 'priceMonthly' => 0, 'featured' => false, 'featureKeys' => ['a', 'b', 'c']],
            ['id' => 'profissional', 'priceMonthly' => 79, 'featured' => true, 'featureKeys' => ['a', 'b', 'c', 'd']],
            ['id' => 'empresa', 'priceMonthly' => 249, 'featured' => false, 'featureKeys' => ['a', 'b', 'c', 'd']],
        ];
    }

    // =====================================================================
    // API pública — memoizada por requisição
    // =====================================================================

    /** @var array<string,mixed>|null */
    private static ?array $cache = null;

    private static function build(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $surveys = self::surveyDefs();
        $responses = self::buildResponses($surveys);

        $contacts = [];
        foreach (self::CONTACT_SEED as $i => [$name, $email, $tags]) {
            $id = $i + 1;
            $rows = array_values(array_filter($responses, fn ($r) => $r['contactId'] === $id));
            $contacts[] = [
                'id' => $id,
                'name' => $name,
                'email' => $email,
                'avatar' => self::avatar($name),
                'tags' => $tags,
                'responseCount' => count($rows),
                'lastAt' => count($rows) ? $rows[count($rows) - 1]['at'] : self::daysAgo(60 + ($id % 30)),
            ];
        }

        return self::$cache = [
            'surveys' => $surveys,
            'responses' => $responses,
            'contacts' => $contacts,
            'templates' => self::templates(),
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function surveys(): array
    {
        return self::build()['surveys'];
    }

    /** @return array<int,array<string,mixed>> */
    public static function responses(): array
    {
        return self::build()['responses'];
    }

    /** @return array<int,array<string,mixed>> */
    public static function contacts(): array
    {
        return self::build()['contacts'];
    }

    /** @return array<string,mixed>|null */
    public static function surveyBySlug(string $slug): ?array
    {
        foreach (self::surveys() as $survey) {
            if ($survey['slug'] === $slug) {
                return $survey;
            }
        }

        return null;
    }

    /** @return array<string,mixed>|null */
    public static function surveyById(int $id): ?array
    {
        foreach (self::surveys() as $survey) {
            if ($survey['id'] === $id) {
                return $survey;
            }
        }

        return null;
    }

    /** Formulários publicados, na ordem em que aparecem no rodapé público. */
    public static function publishedSurveys(int $limit = 3): array
    {
        $out = array_values(array_filter(self::surveys(), fn ($s) => $s['status'] === 'publicado'));

        return array_slice($out, 0, $limit);
    }
}
