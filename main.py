from google import genai

# masukkan api key didalam clients
clients = genai.client(api_key="AIzaSyCRqEo4oGardA6ZtkcCUACw1SyY_SZZyCA")

# pengolahan respon dari AInya
masukkan = input("mau tanya apa? ")
response = clients.model.generate_contents(
    model = "gemini-2.0-flash",
    contents = masukan
)

print(response.text)