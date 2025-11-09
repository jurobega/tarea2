<?php

namespace App\Utils;

class Codigo
{

    public static function pintarNav(string $titulo): void
    {
        echo <<<TXT
        <nav class="bg-gray-900 text-white px-6 py-3 flex justify-between items-center shadow-md">
        <div class="flex items-center space-x-2">
        <i class="fas fa-gavel text-yellow-400 text-xl"></i>
        <a href="index.php" class="text-lg font-semibold hover:text-yellow-300 transition">$titulo</a>
        </div>

        <!-- Derecha: Usuario y Logout -->
        <div class="flex items-center space-x-4">
        <span class="flex items-center space-x-2">
        <i class="fas fa-user-circle text-blue-400 text-lg"></i>
         <input
                    type="text"
                    readonly
                    value="{$_SESSION["email"]}"
                    class="bg-gray-700 text-gray-200 pl-10 pr-3 py-2 rounded-lg text-sm border border-gray-600 focus:outline-none cursor-default w-56" />
        <a href="cerrar.php" 
        class="flex items-center bg-red-600 hover:bg-red-700 text-white font-semibold px-3 py-1.5 rounded-lg transition">
        <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
        </div>
        </nav>
TXT;
    }

    public static function pintarBotones(int $id, bool $pintar): void
    {
        if ($pintar) {
            echo <<<TXT
         <div class="flex items-center justify-end gap-2">

  <!-- Botón Editar -->
    <a href="editar.php?id={$id}"
        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-base"
        title="Editar">
        <i class="fas fa-pen-to-square"></i><span class="hidden sm:inline">Editar</span>
    </a>

    <!-- Botón Borrar -->
    <form method="POST" action="borrar.php" 
        onsubmit="return confirm('¿Borrar definitivamente este vehículo?');" class="inline">
        <input type="hidden" name="id" value="{$id}">
        <button type="submit"
            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-base"
            title="Borrar">
            <i class="fas fa-trash"></i><span class="hidden sm:inline">Borrar</span>
            </button>
        </form>

    </div>
TXT;
        } else {
            echo <<<TXT
            <div class="flex items-center justify-end gap-2">
  <button type="button" disabled
          class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-gray-300 text-gray-500 cursor-not-allowed text-base">
    <i class="fas fa-pen-to-square"></i> Editar
  </button>
  <button type="button" disabled
          class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-gray-300 text-gray-500 cursor-not-allowed text-base">
    <i class="fas fa-trash"></i> Borrar
  </button>
</div>  
TXT;
        }
    }
}
