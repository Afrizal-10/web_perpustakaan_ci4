<?php
/** @var \CodeIgniter\Pager\PagerRenderer $pager */
$pager->setSurroundCount(2);
$group = 'buku';
?>

<nav class="flex items-center justify-center gap-3 select-none text-sm">

    <!-- BACK -->
    <?php if ($pager->hasPrevious($group)): ?>
        <a href="<?= $pager->getPrevious($group) ?>"
           class="px-4 py-2 rounded-xl border
                  text-gray-600 font-medium
                  hover:bg-indigo-50 hover:text-indigo-600
                  transition">
            Back
        </a>
    <?php else: ?>
        <span
            class="px-4 py-2 rounded-xl border
                   text-gray-300 font-medium cursor-not-allowed">
            Back
        </span>
    <?php endif; ?>

    <!-- PAGE NUMBERS -->
    <div class="flex items-center gap-1">
        <?php foreach ($pager->links($group) as $link): ?>
            <a href="<?= $link['uri'] ?>"
               class="min-w-[40px] text-center px-3 py-2 rounded-xl border
                      font-semibold transition
               <?= $link['active']
                    ? 'bg-indigo-600 text-white border-indigo-600 shadow'
                    : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' ?>">
                <?= $link['title'] ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- NEXT -->
    <?php if ($pager->hasNext($group)): ?>
        <a href="<?= $pager->getNext($group) ?>"
           class="px-4 py-2 rounded-xl border
                  text-gray-600 font-medium
                  hover:bg-indigo-50 hover:text-indigo-600
                  transition">
            Next
        </a>
    <?php else: ?>
        <span
            class="px-4 py-2 rounded-xl border
                   text-gray-300 font-medium cursor-not-allowed">
            Next
        </span>
    <?php endif; ?>

</nav>
