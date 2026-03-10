<!DOCTYPE html>
<html>
<head>
    <title>Bioskop Lokal</title>
    <style>
        body { 
            background-color: #c790e0; 
            color: white; 
            font-family: 'Segoe UI', sans-serif; 
            margin: 0; 
            padding: 20px; 
        }
        
        h1 { 
            text-align: center; 
            color: #fdfdfd; 
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 40px;
        }
        
        .main-container { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); 
            gap: 30px; 
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px; 
        }
        
        .card { 
            background: #1a1a1a; 
            border-radius: 15px; 
            overflow: hidden; 
            transition: transform 0.3s ease, border-color 0.3s ease; 
            border: 1px solid #333; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
            display: flex;
            flex-direction: column;
        }
        
        .card:hover { 
            transform: translateY(-10px); 
            border-color: #f1c40f; 
        }
        
        .card img { 
            width: 100%; 
            height: 380px; 
            object-fit: cover; 
        }
        
        .card-info { 
            padding: 20px; 
            text-align: center; 
            flex-grow: 1;
        }

        .card-info h3 {
            margin: 0 0 10px 0;
            font-size: 1.2rem;
        }

        .card-info p {
            color: #aaa;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        
        .btn-pesan { 
            background: #53524d; 
            color: white; 
            padding: 12px; 
            text-decoration: none; 
            display: block; 
            border-radius: 8px; 
            font-weight: bold; 
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-pesan:hover {
            background: #bf9fd2;
        }
    </style>
</head>
<body>

    <h1>🎥Bioskop Lokal📽️</h1>

    <div class="main-container">
        <div class="card">
            <img src="https://fr.web.img4.acsta.net/img/85/e7/85e77c51c172da4aec13679210295a11.jpg">
            <div class="card-info">
                <h3>Sonic 3</h3>
                <p>Action Adventure Comedy</p>
                <p>110 Menit</p>
                <p>27 Februari 2026</p>
                <a href="pilih_kursi.php" class="btn-pesan">Beli Tiket</a>
            </div>
        </div>

        <div class="card">
            <img src="https://tse3.mm.bing.net/th/id/OIP.KtZXAUqljgfvek5hxjs-FgDIEs?pid=Api&P=0&h=220">
            <div class="card-info">
                <h3>Alas Roban</h3>
                <p>Supernatural Horror Urban Legend</p>
                <p>111 Menit</p>
                <p>28 Februari 2026</p>
                <a href="pilih_kursi.php" class="btn-pesan">Beli Tiket</a>
            </div>
        </div>

        <div class="card">
            <img src="https://s.yimg.com/fz/api/res/1.2/1K4dkqCGxxkyXfNbtphxEA--~C/YXBwaWQ9c3JjaGRkO2ZpPWZpbGw7Zm9ybWF0PXdlYnA7aD0zODA7cHhvZmY9NTA7cHlvZmY9MDtxPTgwO3c9MjQw/https://s.yimg.com/zb/imgv1/ab56abe9-ea74-3a73-8d7c-465c0672eff2/t_1024x1024.cf.webp">
            <div class="card-info">
                <h3>Avatar Fire and Ash</h3>
                <p>Epic Science Fiction Fantasy Action</p>
                <p>197 Menit</p>
                <p>29 Maret 2026</p>
                <a href="pilih_kursi.php" class="btn-pesan">Beli Tiket</a>
            </div>
        </div>

        <div class="card">
            <img src="https://s.yimg.com/fz/api/res/1.2/C8V91YbC_62rQA039nGPIQ--~C/YXBwaWQ9c3JjaGRkO2ZpPWZpbGw7Zm9ybWF0PXdlYnA7aD0zODA7cHhvZmY9NTA7cHlvZmY9MDtxPTgwO3c9MjQw/https://s.yimg.com/zb/imgv1/83b3905e-db14-3554-8579-c42323f5e12f/t_1024x1024.cf.webp">
            <div class="card-info">
                <h3>I Can Only Imagine 2</h3>
                <p>Biographical Drama Faith-based</p>
                <p>110 Menit</p>
                <p>30 Maret 2026</p>
                <a href="pilih_kursi.php" class="btn-pesan">Beli Tiket</a>
            </div>
        </div>

        <div class="card">
            <img src="https://s.yimg.com/fz/api/res/1.2/o5rBsFPQWZq1bqSkXFNq3g--~C/YXBwaWQ9c3JjaGRkO2ZpPWZpbGw7Zm9ybWF0PXdlYnA7aD0zODA7cHhvZmY9NTA7cHlvZmY9MDtxPTgwO3c9MjQw/https://s.yimg.com/zb/imgv1/cd3f7166-727e-38d7-99fc-7a13a8336be2/t_1024x1024.cf.webp">
            <div class="card-info">
                <h3>The Wrecking Crew</h3>
                <p>Buddy-Cop Action Comedy</p>
                <p>124 Menit</p>
                <p>31 Maret 2026</p>
                <a href="pilih_kursi.php" class="btn-pesan">Beli Tiket</a>
            </div>
        </div>

        <div class="card">
            <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBwgHBgkIBwgKCgkLDRYPDQwMDRsUFRAWIB0iIiAdHx8kKDQsJCYxJx8fLT0tMTU3Ojo6Iys/RD84QzQ5OjcBCgoKDQwNGg8PGjclHyU3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3N//AABEIALcAeAMBIgACEQEDEQH/xAAcAAABBQEBAQAAAAAAAAAAAAAEAAECAwUGBwj/xAA5EAABAwIEAwQIBAYDAAAAAAABAAIDBBEFEiExE0FRBiJhcQcUMlKBkaGxQsHR8BUjJEPh8VNygv/EABgBAAMBAQAAAAAAAAAAAAAAAAABAgME/8QAHxEBAAIDAQEBAQEBAAAAAAAAAAERAhIhMQNBMmET/9oADAMBAAIRAxEAPwD0SNW2Q8L0SCFwzDuDYtT+s4RWQjd0LreYF14dUts5zjsLAa8z/tfQEIDjY7HReH47ROon1EGXNJFIRoOYP+Fp85Tkpfmc45hlcFC19b76KUc4mZ3jrt5FWlmlrWK1SGezui425rIhjlc9kDNBmcS4cm7/AJrbqCWstpYaoWhp+AJZntcdGWDRck5RoB1umHo3oxozFSV0zm3zOZGJDzsCSB8x+wuydoqcAw52HYLSUkjQ2RkY4gHvnV31JRUrLLnnstI8DucqnXVjhqoEKogK3Ksq0hQsqhEk0pKbWpJpUxSItj7hZrLhFROUziq2lC5cR2/wox1rMQiBDJjZ1uTwLfXT6rsIXK2so4cRopKScdyQb9DyKmOTYnrxIUzB34Y7OHdkh6+SsYBcRk390kb+C38Qwh9JKYZ2ZJWix9145FDupb2LgCfestbSyXQ8Ym4GUNIPxWp2BpWYx2rjjIHBom+tSC3tHZg+Gh/8oCrqImSmljsX2zSEbMHK/ieQWl2J7R4X2ZrKkVFI5nrZbxaphLiA29gWeZOo11SymoXjjM+PX3A21CHk1XGQekukqcXbTtpDFh5OV1XNJlI8cttviu1o5Ya+ljqqSVk1PICWSMOjtbfdYLmK9DOYSq3RlaRituqpG2VxkTOLCogWRMlkO8q4ZyZMok6pKiCtCtj3Q7SiIkqAyEarQgjusoPOlkVT1DojvdTIGVmEU+IQcKpYD7rubfJeVYtHNRVU1K8MY+NxaO9qbc7WXrcVZmagcXbh7qeprKukieWQuL5OGC7KBySiZgv14x6o5kZdvc3J5k9UBNTl0t7bKqbtKfWHhjA6K+mbQ28UfFUtlZnDO6bG5U537Lqw5HA7acW8fktjs72hxPs46QUbo5GSsa20+Z4aGkkZddNz81jwVXFqZad7cr2HbwT1kr4rRxtzdfFTXWnJipfQEUvHpopSGhz2AkNNwDbUKmUi64jsf2kfJDEysbwnPBu2+xH6jX4LsHPuLg3B5qscXNlGqmYoV5VspQzytoZmLklAnVJVQUNKva/RChWMSkhbHIhiEYVe1ykC2GwU3ASxvif7L2lp8iLIdrlY16k3zti+HOoqyWnlbkkjcWOA6jT8lOnrC2nbFI4DLYg+IXZ+lXCeDijcRiYclSO+B7wFvtZcCQJB3T8CrqJjq4y16afEJBiBqmWNjoDzCsnxmqlIMdoh0GqFe1oKnBCZnhjGlxOgAGpVawmc5bfZ3E6s18HDa+aTZrb7nz6L3DCIJqfDo46lzS/V1m3s25va56Lk/R52UOFxeuVkbfWn+y0/2hrz6ldu7RKYgpy4pkQsgRL0PInBBzukndukqJSAphNY8kzZoiXBsrCRuMw0WZrmKxpKHZUQOOWOaNzjsA4aqbZonPLGSsLxu0OFwipFimvUw9BiohDsnGjD9speL3VrZGkHK4G25B2SoWbFMPpsYon0lY27HbOG7T1C8txn0eYvTzO9TjFVFyfGbH4heqcaNsYlMjQz3idFdHWRcPi8VpjG776BVAt47h/o87QVbhxKdkDOs5svR+zXYuiwVgke7j1RGslrW8BzXQQ1lPNcRzMeQLkNcCnjqoJiRDPHIbXsx4P2R0rW91oDWiwGwCrcVB08V7cVl82UDMN+nmq5Zo2Zg+RjS0XN3bDqigTyqXp2zRS3MUjHge64FQc9pcWBwzDdt9QmashOk5JUSDmjKb325LNonRtmghYYZ2FpAcGWewW/EtctNtN1Qzi5wbO1G5Gjj46KMZ4Ji5BmC78SEDAJBl4ZAtY5OSrmNLJRxxUYHrILeG1re803G60jxMvdMnsndgvm0t8N05EwO1rk3LRrbMB9rp7JplTMfwqy8UPCdO5r5CLlmo1t4eaKqqX+rhhZIRFVd2W34sovf42sj+/kbfMLk5rN18NEiZxs0WIcB1Gun0unseqqYNiqYHygNiDC1pPssdpv00uAqaktkM8lPYtIjDnjVrnZxbzsPuEUXVNtGAkgaHkf0upXk4jMpl4et7tt00280oFLGiVsU3GdGRkNsjSOR8Sshr6aTD6KKkyOrm5C0xt7zLWzXPS11qSOmzuDM3OwsLWtpr1up/zGtaG5Sdc19vsqiRTImjE7hE4lrXV8moOo7psVRWPme2ubUD+aymDS7k/vbhbBdOdclr2tsCDzP3+QTFtRc5raW+IRsWoGaSmdVwyUhaeHcyvYNAy2oP0Q8bpo5W1skD2iRx4ry4WyG2XTfTT6rSPHsA5thYXs3fQ+fgmkMtn6OIHK241028k7gUsckpuGpTKbUsCcJgpBZLogpAphZcr297SfwXDxBSPtWzghpH9tvN3n0RBLe1HbGjwMGFg9YrP+IGwZ/wBjy8lxp9JeMF+ZtNS5emUm31XESzySyGSRxe9xuXOJJJ8VFhK0qA9XwT0kUtTIIsUpjTOOgljdmb8RuPqu6hkjmjbJC9r2OF2uabghfOrWOce45riOWy9A9GeN1MdeMKqC50MrSYbm4a4XJHyB+SU/4rXj04BLKpgJZVNpV2UbK0hNZFhUQokK0hMQixSghJWFqdOxSsKQ3SDCnss7XRyuC7c0kc+JRh8YIMQuT5ld4AuS7f4e+WngrY3HLEckjPeB2/NOxEdeeVmB3del2908liy0s7JhEYyXHawXZUJfwQZG5TfRvQJGEcbPYW1RsvVzpwpsVE+YyHPEe8Bax1V2APZhuJ01U0va1jw48M2uOY+VwiMaOWhkijFy4gP+d1mYdMHdx9tTz5FFzS4xi30LTTRVUDJ6d4fFIMzSOitsuD9HOLFs38Knf3X6wl3I7kfH8l6fBSMy3e25URlc0w+mOk9ZZCgQtWWhZu02VPqoG5TnKvUxMM+yVijHQgHQKD2ABGygZSVjwElVhAEKWiGDlMPWbVblCwu1+HV9fRQx4fG2QiTM9heGk6WFidFtiQJ+KORsiyeQskedJLB7bgtvtYq0SBo1K3u2OBuhqzX4fC57ZzaSKGH2Dpr3Rc31JKzqLsni1fC6SUtpBbuNmvmcfIbfvRNcdYlQG1AkaRo5c5LBJST2IuDqD1XUyUdRh9U6mq2ZZW763B8QU8lLFOLSAEcgURNKkHgtfaWJzJMk0ZBY4GxuNl7rguMjEKCGpb+Jveb0PMLwZuDtqp3MoeITH7ThcjyH7C6js3iGI4FIG1BkmoXmzy6MtMTupHQ6a67KZxn2CzrOKl686uHRUSVvghIXMmja9hu07FJzEXfrD/nSx1SSqnSkqtzbKJVHR3OSVTinTs6CiVTEiDD1MOUqoVxFIOQmdTD0AUHJiUOHrOx/GWYNhr6pzM7hoxp2J8fBOr4U86zu2pozHEHStFWD3G88p69PBcnLHM8Np4DllcMznE+y3b56qdK+aqmmq6sl8shu4u3v+/pZKidnjnrn3HG9g9GC4Hz3V6UW9tSkdDSR8CFuVreW3xUo8UL3PbYEMdkN9QdL/wCFiOikrpnNkfl2zNF7OF7/AKoikp2U7ZYs12yOzG5va6vGOoznjvuzFa10Bhae6wAsHS/JbufTdeZYBXupMTZE9xs+4t4/7H1Xfia4uFhnjrk0xnaLFueOqqe9DOlVbpUjXuckg3TJJigwepcRCB6kHp0oVnUhIhA9SzoIVxFy/bj+p9QprnvPc7Twtr8NSt/iLku0FayfGTHC7O+na2MtBsQXd4/SxPRV8/6Z/T+QeI/yKPgQ2bLMRE23U/oLpqSZlRTubEBwg8xsB2yt0/IrOqKkSY6SSTHQxFxPVxGv3+itwirNTSNnfYXc4WaNtbLWUQ06bLG3Iy4a0W1N05cCwutq126AwytZViofGO4yTK0nc25q2eUx0NRINS1hIS/RYalxBtbPDURgx987fT6WXpFFU8SmY4721814xhsppSHi7r65W6L1HCKgPpgWizXNDgPul9Y8V8v1tOmVbpUMZVU6RZU1EulSQRkSVRBKPW/BP635pJKqTcn9cPROKw9EkkVAuUKqvkhppZImtMjWnIHbZuV1ykFMzDopayZxmma1xzEa9XHzJ38LBJJXjDL6T+OXilmNLUvdYvqCGuPx1/Na2BOLcLI917h9QkkqyTj6bBiaatq6UHuGzx4fsEfJa0FpA+N4uHgg/FJJTkvFzUMUlNWtiltmY4A2N132DSlsBb0OiSSefgw9keZiq3SlJJZtUDKUkkk6TMv/2Q==">
            <div class="card-info">
                <h3>STORY OF DINDA</h3>
                <p>Romance/Drama</p>
                <p>59 Menit</p>
                <p>22 Maret 2026</p>
                <a href="pilih_kursi.php" class="btn-pesan">Beli Tiket</a>
</div>
</div>
    <div class="card">
            <img src="data:image/jpeg;base64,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" alt="Poster Film">
            <div class="card-info">
                <h3>Annabel</h3>
                <p>Horror</p>
                <p>112 Menit</p>
                <p>1 Maret 2026</p>
                <a href="pilih_kursi.php" class="btn-pesan">Beli Tiket</a>
</div>
</div>

<div class="main-container">
        <div class="card">
            <img src="https://s.yimg.com/fz/api/res/1.2/eLDgIMXT9AJyCZ4qCqzJew--~C/YXBwaWQ9c3JjaGRkO2ZpPW9wdGk7aD0xMjA7cHlvZmY9NTA7dz04MA--/https://s.yimg.com/zb/imgv1/a73fdc39-572f-3549-b9b5-1442947d846d/t_140x140" alt="Poster Film">
            <div class="card-info">
                <h3>Sabar dulu dong</h3>
                <p> comedy </p>
                <p>81 Menit</p>
                <p>31 Maret 2026</p>
                <a href="pilih_kursi.php" class="btn-pesan">Beli Tiket</a>
            </div>
        </div>
 </body>
</html>