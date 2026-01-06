camera.fov = 20

def update():
    bird.y = bird.y - 4 * time.dt
    for p in pipes:
        p.x = p.x - 2 * time.dt
        if bird.intersects(p).hit or bird.y < -10:
            # Handle collision or out of bounds
            reset_game()

def input(key):
    if key == 'space':
        bird.y = bird.y + 3

pipes = []
pipe = Entity(model='quad',
              color=color.green,
              texture='white_cube',
              position=(20, 10),
              scale=(3, 15, 1),
              collider='box')

import random as r

def newPipe():
    y = r.randint(4, 12)
    new1 = duplicate(pipe, y=y)
    pipes.append(new1)

def reset_game():
    bird.y = 0
    for p in pipes:
        destroy(p)
    pipes.clear()
    # Optionally, create initial pipes
    newPipe()