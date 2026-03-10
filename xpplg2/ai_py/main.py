import google.generateai as genai
i
# ambil model
model = genai.GenarativeModel("gemini-3-flash-preview")

# menggunakan key API sendiri
genai.configure(api_key="AIzaSyDxGxeM88UDWN0Pj3t5F-HLPZgJALscjcg")

# pertanyaan
ask = input("mau tanya apa?")

# mengolah oso dari pertanyaan
response = model.generate_content(ask)

# output
print(response.text)