import subprocess

print("Bitte geben Sie die folgenden Informationen ein:")

input("Drücken Sie Enter um fortzufahren...")

prompt_data = {
    "Role": "",
    "Ziel" : "",
    "Ton/Format" : "",
    "Anweisungen" : "",
    "Beispiel": ""
}

for key in prompt_data:
    while True:
        prompt_data[key]  = input(f"{key}:")
        if prompt_data[key] == "" and (key == "Role" or key == "Ziel" or key == "Anweisungen"):
            print(f"{key} darf nicht leer sein.")
        else:
            break
prompt = ""
for key in prompt_data:
    prompt += f"{key}: {prompt_data[key]}\n" if prompt_data[key] != "" else ""


subprocess.run(['xclip', '-selection', 'clipboard'], input=prompt.encode('utf-8'))