package polimorfisme;

public class Poli {
    public static void main(String[] args) {
        BangunDatar obj;
        obj = new persegi();
        obj.hitungLuas();
    }
}

interface BangunDatar {

    void hitungLuas();

    void info();
}

class persegi implements BangunDatar {

    @Override
    public void hitungLuas() {
        int sisi = 10;
        int luas = sisi *sisi;
        System.out.println(luas);
    }

    @Override
    public void info() {
        // TODO Auto-generated method stub
        throw new UnsupportedOperationException("Unimplemented method 'info'");
    }
    
}