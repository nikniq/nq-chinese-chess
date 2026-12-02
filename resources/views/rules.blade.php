@extends('layouts.app')
@section('title', 'How to Play Chinese Chess')
@section('description', 'The rules of Chinese Chess (Xiangqi) on one page: the board, how each piece moves, check, checkmate and how scoring works.')
@section('content')
<article class="card prose">
    <h1>How to play Chinese Chess</h1>
    <p class="lead small">Two armies, Red and Black, face each other across a river. Red moves first. You win by trapping the enemy general so it cannot escape capture.</p>

    <nav class="small muted">On this page: <a href="#quick-start">Quick start</a> · <a href="#pieces">Pieces</a> · <a href="#endings">Endings</a> · <a href="#strategy">Strategy tips</a> · <a href="#controls">Controls</a> · <a href="#scoring">Scoring</a></nav>

    <h2 id="quick-start">Quick start</h2>
    <ol>
        <li>Open <a href="{{ route('play') }}">Play</a>. You are <strong>Red</strong>, at the bottom, and you move first.</li>
        <li>Click one of your pieces. Green dots show every legal move; a green ring means you can capture.</li>
        <li>Click a dot to move. The computer replies straight away.</li>
        <li>Keep going until one general is checkmated. The coach box beside the board explains each piece and warns you about checks.</li>
    </ol>

    <h2>The board</h2>
    <p>Pieces stand on the <strong>intersections</strong> of a 9 × 10 grid, not inside the squares. The <strong>river</strong> across the middle limits elephants and changes how soldiers move. Each side has a <strong>palace</strong>: the 3 × 3 area marked with an X, which the general and advisors may never leave.</p>

    <h2 id="pieces">The pieces</h2>
    <div class="piece-table">
        @foreach ([
            ['帥', '將', 'General', 'One point along a line (not diagonally), and only inside the palace. The two generals may never face each other on the same file with nothing between them — the "flying general" rule.'],
            ['仕', '士', 'Advisor', 'One point diagonally, inside the palace only.'],
            ['相', '象', 'Elephant', 'Exactly two points diagonally. It cannot cross the river, and it is blocked if a piece sits on the point in between.'],
            ['傌', '馬', 'Horse', 'One point straight, then one diagonally outward — like a chess knight, but it is blocked if a piece sits on the first point ("hobbling the horse").'],
            ['俥', '車', 'Chariot', 'Any distance along a line, like a chess rook. The strongest piece on the board.'],
            ['炮', '砲', 'Cannon', 'Moves like a chariot, but to capture it must jump exactly one piece (of either colour) along the line.'],
            ['兵', '卒', 'Soldier', 'One point forward. After crossing the river it may also step sideways. It never moves backward.'],
        ] as [$red, $black, $name, $how])
            <div class="piece-row">
                <div class="pieces"><span class="pc red">{{ $red }}</span><span class="pc blk">{{ $black }}</span></div>
                <div><h3>{{ $name }}</h3><p>{{ $how }}</p></div>
            </div>
        @endforeach
    </div>

    <h2 id="endings">Check, checkmate and other endings</h2>
    <ul>
        <li><strong>Check:</strong> your general is under attack. You must get out of it on your next move.</li>
        <li><strong>Checkmate:</strong> no move gets out of check — you lose.</li>
        <li><strong>No legal moves:</strong> unlike international chess, a player who cannot move also <em>loses</em>. There is no stalemate draw.</li>
        <li><strong>Repetition:</strong> here, the same position occurring three times is a draw, and so is a game reaching 150 moves each.</li>
    </ul>

    <h2 id="strategy">Strategy tips</h2>
    <p>Rough piece values, for deciding whether a trade is worth it: Chariot 9 · Cannon 4½ · Horse 4 · Advisor 2 · Elephant 2 · Soldier 1 (2 once across the river). The general is beyond value.</p>
    <div class="tips-grid">
        <div><h3>Opening</h3><p>Move a cannon to the centre file to aim at the enemy general, bring out your horses, then get both chariots onto open files. Don't rush soldiers forward.</p></div>
        <div><h3>Middle game</h3><p>Chariots and cannons work best together along the same line. Look for double attacks, and for pieces that open a line when they move (discovered attacks).</p></div>
        <div><h3>Defence</h3><p>Keep advisors and elephants at home: a general without them is easy to mate. Before every move, ask what your opponent is threatening.</p></div>
        <div><h3>Endgame</h3><p>Horses improve as the board empties; cannons get weaker because they have fewer pieces to jump. Use your own general to control the file facing the enemy general.</p></div>
        <div><h3>Checkmate patterns</h3><p>Common mates: a cannon behind a horse or chariot on the centre file, two chariots side by side, or a horse trapping a general boxed in by its own advisors.</p></div>
        <div><h3>Getting better</h3><p>Start on Easy until you win regularly. Use hints to learn, then play without them to score. Playing as Black (flip the board in friend mode) is good practice.</p></div>
    </div>

    <h2 id="controls">Controls</h2>
    <ul>
        <li><strong>Hint</strong> (<kbd>H</kbd>): highlights a good move in gold and explains why.</li>
        <li><strong>Undo</strong> (<kbd>U</kbd>): takes back your last move and the computer's reply.</li>
        <li><strong>Flip</strong> (<kbd>F</kbd>): turns the board around. <kbd>Esc</kbd> deselects a piece.</li>
        <li><strong>Resign</strong> ends the game as a loss. Unfinished games are saved in your browser, so you can come back later.</li>
        <li><strong>Show threats</strong> rings your pieces that can be captured: red if the capture is free, orange if you can take back.</li>
        <li><strong>Review</strong>: click any move in the list, or use <kbd>←</kbd> <kbd>→</kbd>, to step back through the game. Click the board or ⏭ to return.</li>
        <li><strong>Material</strong> under the controls shows who is ahead in pieces, using the values above.</li>
        <li><strong>Friend mode</strong> lets two people take turns on one device.</li>
    </ul>

    <h2 id="scoring">Scoring</h2>
    <p>Signed-in players earn points for ranked games against the computer:</p>
    <table class="small-table">
        <thead><tr><th>Strength</th><th>Win</th><th>Draw</th><th>Loss</th></tr></thead>
        <tbody>
            <tr><td>Easy</td><td>10</td><td>3</td><td>0</td></tr>
            <tr><td>Medium</td><td>20</td><td>6</td><td>0</td></tr>
            <tr><td>Hard</td><td>30</td><td>9</td><td>0</td></tr>
        </tbody>
    </table>
    <p>Using <strong>undo</strong> or a <strong>hint</strong> makes that game unranked. Games against a friend are never scored.</p>

    <p><a href="{{ route('play') }}" class="btn">Start a game</a></p>
</article>
@endsection
