<?php

/*
 * Define as seções e campos editáveis. O painel é gerado a partir deste arquivo.
 * type: text | textarea | lines (um item por linha) | email | image
 * default: valor usado enquanto nada foi salvo (imagem: caminho dentro de public/)
 */
return [
    'sections' => [

        'brand' => ['title' => 'Cabeçalho e rodapé', 'description' => 'Informações que identificam o consultório em todas as páginas.', 'fields' => [
            'logo'          => ['type' => 'image', 'label' => 'Logo', 'default' => null, 'fit' => 'contain'],
            'name'          => ['type' => 'text', 'label' => 'Nome', 'default' => 'Pedro Diaz'],
            'role'          => ['type' => 'text', 'label' => 'Profissão', 'default' => 'Psicólogo Clínico'],
            'crp'           => ['type' => 'text', 'label' => 'CRP', 'default' => ''],
            'header_button' => ['type' => 'text', 'label' => 'Texto do botão do menu', 'default' => 'Vamos conversar'],
            'footer_text'   => ['type' => 'textarea', 'label' => 'Frase do rodapé', 'default' => 'Um espaço de escuta, cuidado e respeito à singularidade de cada história.'],
        ]],

        'hero' => ['title' => 'Início (topo)', 'description' => 'Primeiro conteúdo que as pessoas encontram ao acessar o site.', 'fields' => [
            'label'           => ['type' => 'text', 'label' => 'Etiqueta', 'default' => 'Psicologia clínica | Atendimento on-line'],
            'title_before'    => ['type' => 'text', 'label' => 'Título (parte normal)', 'default' => 'Um espaço para escutar, compreender e'],
            'title_highlight' => ['type' => 'text', 'label' => 'Título (parte destacada)', 'default' => 'acolher sua história.'],
            'btn_primary'     => ['type' => 'text', 'label' => 'Botão principal', 'default' => 'Agendar atendimento'],
            'text'            => ['type' => 'textarea', 'label' => 'Subtítulo', 'default' => 'A psicoterapia é um espaço de escuta e reflexão, onde suas experiências, sentimentos e questões podem encontrar lugar e significado.'],
            'btn_secondary'   => ['type' => 'text', 'label' => 'Botão secundário', 'default' => 'Conheça meu trabalho'],
            'image'           => ['type' => 'image', 'label' => 'Foto', 'default' => 'images/perfil-1.png'],
            'image_alt'       => ['type' => 'text', 'full' => true, 'label' => 'Descrição da foto (acessibilidade)', 'default' => 'Retrato de perfil'],
            'caption'         => ['type' => 'text', 'full' => true, 'label' => 'Legenda da foto', 'default' => 'Imagem ilustrativa · 0001 - Perfil'],
        ]],

        'banner' => ['title' => 'Faixa de frase', 'description' => 'Uma pausa breve entre os conteúdos principais.', 'fields' => [
            'text' => ['type' => 'text', 'label' => 'Frase', 'default' => 'Um espaço de escuta, acolhimento e transformação.'],
        ]],

        'sobre' => ['title' => 'Sobre mim', 'description' => 'Apresente sua trajetória e a forma como conduz o cuidado.', 'fields' => [
            'label' => ['type' => 'text', 'label' => 'Etiqueta', 'default' => '01 / Sobre mim'],
            'title' => ['type' => 'text', 'label' => 'Título', 'default' => 'Prazer, sou Pedro Diaz.'],
            'text1' => ['type' => 'textarea', 'label' => 'Parágrafo 1', 'default' => 'Sou psicólogo clínico de orientação psicanalítica, formado em 2026. Minha trajetória profissional inclui dois anos de atuação no plantão psicológico e formação em suicidologia.'],
            'text2' => ['type' => 'textarea', 'label' => 'Parágrafo 2', 'default' => 'Acredito na importância de um espaço de escuta ética e acolhedora, no qual cada pessoa possa falar sobre suas experiências, angústias e questões singulares.'],
            'items' => ['type' => 'lines', 'label' => 'Lista de destaques (um por linha)', 'default' => "Psicólogo clínico\nOrientação psicanalítica\nFormação em suicidologia\nDois anos em plantão psicológico"],
        ]],

        'atuacao' => ['title' => 'Atuação', 'description' => 'Explique com clareza os temas que fazem parte do seu trabalho.', 'fields' => [
            'label'           => ['type' => 'text', 'label' => 'Etiqueta', 'default' => '02 / Orientação psicanalítica'],
            'title_before'    => ['type' => 'text', 'label' => 'Título (parte normal)', 'default' => 'Cada história merece ser escutada em sua'],
            'title_highlight' => ['type' => 'text', 'label' => 'Título (parte destacada)', 'default' => 'singularidade.'],
            'text1'           => ['type' => 'textarea', 'label' => 'Parágrafo 1', 'default' => 'A orientação psicanalítica propõe um espaço de escuta e investigação das experiências, sentimentos e conflitos que atravessam a vida de cada pessoa.'],
            'text2'           => ['type' => 'textarea', 'label' => 'Parágrafo 2', 'default' => 'Por meio da fala e da escuta, é possível construir novas formas de compreender a própria história e as questões que surgem ao longo da vida.'],
        ]],

        'atendimento' => ['title' => 'Atendimento', 'description' => 'Detalhes práticos para quem deseja iniciar o acompanhamento.', 'fields' => [
            'label'  => ['type' => 'text', 'label' => 'Etiqueta', 'default' => '03 / Psicoterapia on-line'],
            'title'  => ['type' => 'text', 'label' => 'Título', 'default' => 'Acolhimento onde você estiver.'],
            'text'   => ['type' => 'textarea', 'label' => 'Texto', 'default' => 'Os atendimentos acontecem de forma on-line, proporcionando um espaço de escuta e acompanhamento psicológico com privacidade e comodidade.'],
            'button' => ['type' => 'text', 'label' => 'Botão', 'default' => 'Tenho interesse no atendimento'],
            'items'  => ['type' => 'lines', 'label' => 'Lista (um item por linha)', 'default' => "Atendimento on-line\nAmbiente reservado\nFacilidade de acesso"],
        ]],

        'contato' => ['title' => 'Contato', 'description' => 'Canais disponíveis para dúvidas e agendamentos.', 'fields' => [
            'label'     => ['type' => 'text', 'label' => 'Etiqueta', 'default' => '04 / Contato'],
            'title'     => ['type' => 'text', 'label' => 'Título', 'default' => 'Vamos conversar?'],
            'text'      => ['type' => 'textarea', 'label' => 'Texto', 'default' => 'Dar o primeiro passo pode ser difícil, mas você não precisa encontrar todas as respostas antes de começar. Entre em contato para saber mais sobre os atendimentos.'],
            'button'    => ['type' => 'text', 'label' => 'Botão do WhatsApp', 'default' => 'Conversar pelo WhatsApp'],
            'phone'     => ['type' => 'text', 'label' => 'Celular / WhatsApp', 'default' => '(18) 99770-1408'],
            'email'     => ['type' => 'email', 'label' => 'E-mail', 'default' => 'psi.pedrospd@protonmail.com'],
            'instagram' => ['type' => 'text', 'label' => 'Instagram', 'default' => '@psi.pedrodiaz'],
        ]],
    ],
];