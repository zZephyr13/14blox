<?php
header('Content-Type: text/plain');

$domain = 'rbx.pii.at';
$mapPath = '/Baseplate.rbxl';

echo <<<LUA
-- Visit script for rbx.pii.at
-- WITH FULL GAME LOOP

print("Loading map from http://{$domain}{$mappath}"/)

-- Load the game map
pcall(function()
    game:Load("http://{$domain}{$mappath}"/)
end)

-- Configure the Visit service
local visit = game:GetService("Visit")
visit:SetUploadUrl("")

-- Create the local player
local player = game:GetService("Players"):CreateLocalPlayer(1)
math.randomseed(tick())
local guestNum = math.random(1000, 9999)
player.Name = "Guest" .. guestNum
player.CharacterAppearance = "http://{$domain}/asset/avatar.png"

-- Load character
player:LoadCharacter()

-- ==== ЗАПУСК ФИЗИКИ И ИГРОВОГО ЦИКЛА ====
local runService = game:GetService("RunService")
runService:Run()

-- Активация управления персонажем
pcall(function()
    local char = player.Character
    if char then
        local humanoid = char:FindFirstChild("Humanoid")
        if humanoid then
            humanoid:SetControlEnabled(Enum.HumanoidControlType.Standard, true)
            print("Humanoid controls enabled for " .. player.Name)
        end
    end
end)

print("Game loaded and running. Player: " .. player.Name)
print("RunService started - physics should work now")
LUA;
?>
