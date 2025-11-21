import pygame
import random
import sys

# Inisialisasi pygame
pygame.init()

# Ukuran layar
lebar = 800
tinggi = 600
layar = pygame.display.set_mode((lebar, tinggi))
pygame.display.set_caption("Game Tangkap Bola 🎮")

# Warna
PUTIH = (255, 255, 255)
MERAH = (255, 0, 0)
BIRU = (0, 0, 255)
HIJAU = (0, 255, 0)
HITAM = (0, 0, 0)

# Pemain
player_size = 80
player_x = lebar // 2 - player_size // 2
player_y = tinggi - 50
player_speed = 10

# Bola
bola_size = 30
bola_x = random.randint(0, lebar - bola_size)
bola_y = -bola_size
bola_speed = 7

# Skor
skor = 0
font = pygame.font.SysFont("Arial", 30)

# Game loop
clock = pygame.time.Clock()
while True:
    layar.fill(HITAM)

    # Event handler
    for event in pygame.event.get():
        if event.type == pygame.QUIT:
            pygame.quit()
            sys.exit()

    # Kontrol pemain
    tombol = pygame.key.get_pressed()
    if tombol[pygame.K_LEFT] and player_x > 0:
        player_x -= player_speed
    if tombol[pygame.K_RIGHT] and player_x < lebar - player_size:
        player_x += player_speed

    # Gerakan bola
    bola_y += bola_speed
    if bola_y > tinggi:
        bola_y = -bola_size
        bola_x = random.randint(0, lebar - bola_size)

    # Deteksi tabrakan
    if (player_x < bola_x < player_x + player_size or player_x < bola_x + bola_size < player_x + player_size) and \
       (player_y < bola_y + bola_size < player_y + 30):
        skor += 1
        bola_y = -bola_size
        bola_x = random.randint(0, lebar - bola_size)

    # Gambar pemain dan bola
    pygame.draw.rect(layar, BIRU, (player_x, player_y, player_size, 20))
    pygame.draw.circle(layar, MERAH, (bola_x + bola_size // 2, bola_y + bola_size // 2), bola_size // 2)

    # Tampilkan skor
    teks_skor = font.render(f"Skor: {skor}", True, PUTIH)
    layar.blit(teks_skor, (10, 10))

    # Update layar
    pygame.display.flip()
    clock.tick(30)
import pygame
import random
import sys

# Inisialisasi pygame
pygame.init()

# Ukuran layar
lebar = 800
tinggi = 600
layar = pygame.display.set_mode((lebar, tinggi))
pygame.display.set_caption("Game Tangkap Bola 🎮")

# Warna
PUTIH = (255, 255, 255)
MERAH = (255, 0, 0)
BIRU = (0, 0, 255)
HIJAU = (0, 255, 0)
HITAM = (0, 0, 0)

# Pemain
player_size = 80
player_x = lebar // 2 - player_size // 2
player_y = tinggi - 50
player_speed = 10

# Bola
bola_size = 30
bola_x = random.randint(0, lebar - bola_size)
bola_y = -bola_size
bola_speed = 7

# Skor
skor = 0
font = pygame.font.SysFont("Arial", 30)

# Game loop
clock = pygame.time.Clock()
while True:
    layar.fill(HITAM)

    # Event handler
    for event in pygame.event.get():
        if event.type == pygame.QUIT:
            pygame.quit()
            sys.exit()

    # Kontrol pemain
    tombol = pygame.key.get_pressed()
    if tombol[pygame.K_LEFT] and player_x > 0:
        player_x -= player_speed
    if tombol[pygame.K_RIGHT] and player_x < lebar - player_size:
        player_x += player_speed

    # Gerakan bola
    bola_y += bola_speed
    if bola_y > tinggi:
        bola_y = -bola_size
        bola_x = random.randint(0, lebar - bola_size)

    # Deteksi tabrakan
    if (player_x < bola_x < player_x + player_size or player_x < bola_x + bola_size < player_x + player_size) and \
       (player_y < bola_y + bola_size < player_y + 30):
        skor += 1
        bola_y = -bola_size
        bola_x = random.randint(0, lebar - bola_size)

    # Gambar pemain dan bola
    pygame.draw.rect(layar, BIRU, (player_x, player_y, player_size, 20))
    pygame.draw.circle(layar, MERAH, (bola_x + bola_size // 2, bola_y + bola_size // 2), bola_size // 2)

    # Tampilkan skor
    teks_skor = font.render(f"Skor: {skor}", True, PUTIH)
    layar.blit(teks_skor, (10, 10))

    # Update layar
    pygame.display.flip()
    clock.tick(30)
